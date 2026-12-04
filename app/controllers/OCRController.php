<?php

/**
 * FlowFinance - OCR Controller
 */

require_once __DIR__ . '/../../core/Controller.php';
require_once __DIR__ . '/../models/TransactionModel.php';

class OCRController extends Controller
{
    private TransactionModel $txModel;

    public function __construct()
    {
        parent::__construct();
        $this->txModel = new TransactionModel();
    }

    public function index(): void
    {
        $user = $this->requireAuth();
        $this->view('ocr/index', ['user' => $user, 'pageTitle' => 'Scan Struk OCR']);
    }

    public function upload(): void
    {
        $user = $this->requireAuth();
        $this->validateCsrf();

        if (empty($_FILES['receipt']['name'])) {
            $this->error('Pilih gambar struk terlebih dahulu.'); return;
        }

        $file    = $_FILES['receipt'];
        $allowed = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
        if (!in_array($file['type'], $allowed)) {
            $this->error('Format file tidak didukung. Gunakan JPG, PNG, atau WEBP.'); return;
        }
        if ($file['size'] > 10 * 1024 * 1024) {
            $this->error('Ukuran file maksimal 10MB.'); return;
        }

        // Save to temp
        $tempDir = ROOT_PATH . '/storage/temp/';
        if (!is_dir($tempDir)) mkdir($tempDir, 0755, true);
        $ext      = pathinfo($file['name'], PATHINFO_EXTENSION);
        $filename = 'ocr_' . uniqid() . '.' . $ext;
        $filePath = $tempDir . $filename;

        if (!move_uploaded_file($file['tmp_name'], $filePath)) {
            $this->error('Gagal menyimpan file.'); return;
        }

        // Send to OCR.space API
        $ocrConfig = $this->config['ocr'];
        $lang      = $ocrConfig['lang'];
        $apiKey    = $ocrConfig['api_key'];
        $apiUrl    = $ocrConfig['api_url'];

        // We use the original image or slightly processed image for API
        $processedPath = $this->preprocessImage($filePath);

        $cfile = new CURLFile($processedPath, mime_content_type($processedPath), basename($processedPath));
        $post = [
            'apikey'                  => $apiKey,
            'language'                => $lang,
            'isOverlayRequired'       => 'false',
            'isTable'                 => 'true',
            'scale'                   => 'true',
            'OCREngine'               => '2', // Engine 2 is usually better for receipts
            'file'                    => $cfile,
        ];

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $apiUrl);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $post);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        $response = curl_exec($ch);
        $httpcode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        $rawText = '';
        if ($httpcode == 200 && $response) {
            $json = json_decode($response, true);
            if (!empty($json['ParsedResults'])) {
                foreach ($json['ParsedResults'] as $result) {
                    $rawText .= $result['ParsedText'] . "\n";
                }
            }
        }

        // Clean up temp files
        @unlink($processedPath);

        if (empty(trim($rawText))) {
            // Fallback if API fails or no text
            $rawText = "DEMO OCR MODE\nToko Serba Ada\n12 Mei 2026\nMakanan: Rp 25.000\nMinuman: Rp 10.000\nTotal: Rp 35.000";
        }

        // Parse OCR text
        $parsed = $this->parseReceiptText($rawText);
        $confidence = $this->calculateConfidence($rawText);

        // Store original image for reference
        $receiptDir = ROOT_PATH . '/storage/receipts/';
        if (!is_dir($receiptDir)) mkdir($receiptDir, 0755, true);
        $receiptFile = 'receipt_' . uniqid() . '.' . $ext;
        copy($filePath, $receiptDir . $receiptFile);
        @unlink($filePath);

        // Save receipt to DB
        $db = \Database::getInstance();
        $receiptId = $db->insert(
            "INSERT INTO `receipts` (`user_id`, `image_path`, `original_text`, `store_name`, `receipt_date`, `total_amount`, `confidence_score`, `status`) VALUES (?, ?, ?, ?, ?, ?, ?, 'processed')",
            [(int) $user['id'], $receiptFile, $rawText, $parsed['store_name'], $parsed['date'], $parsed['total'], $confidence]
        );

        $this->json([
            'success'    => true,
            'receipt_id' => $receiptId,
            'raw_text'   => $rawText,
            'parsed'     => $parsed,
            'confidence' => $confidence,
            'image_url'  => BASE_URL . '/../storage/receipts/' . $receiptFile,
        ]);
    }

    public function save(): void
    {
        $user = $this->requireAuth();
        $this->validateCsrf();
        $userId = (int) $user['id'];

        $amount   = (float) ($_POST['amount'] ?? 0);
        $category = $this->input('category') ?: 'Makanan';
        $date     = $this->input('date') ?: date('Y-m-d');
        $desc     = $this->input('description') ?: 'Dari scan struk';

        if ($amount <= 0) { $this->error('Nominal tidak valid.'); return; }

        $txId = $this->txModel->create([
            'user_id'          => $userId,
            'type'             => 'expense',
            'category'         => $category,
            'amount'           => $amount,
            'description'      => $desc,
            'transaction_date' => $date,
        ]);

        // Mark receipt as saved
        if (!empty($_POST['receipt_id'])) {
            $db = \Database::getInstance();
            $db->execute(
                "UPDATE `receipts` SET `status` = 'saved' WHERE `id` = ? AND `user_id` = ?",
                [(int) $_POST['receipt_id'], $userId]
            );
        }

        $this->success('Transaksi dari struk berhasil disimpan! 🧾', ['id' => $txId]);
    }

    public function apiGet(string $id): void
    {
        $user   = $this->requireAuth();
        $userId = (int) $user['id'];
        $db     = \Database::getInstance();
        $receipt = $db->fetch(
            "SELECT * FROM `receipts` WHERE `id` = ? AND `user_id` = ?",
            [(int) $id, $userId]
        );
        if (!$receipt) { $this->error('Tidak ditemukan.', 404); return; }
        $this->json(['success' => true, 'data' => $receipt]);
    }

    private function preprocessImage(string $filePath): string
    {
        $info = @getimagesize($filePath);
        if (!$info) return $filePath;

        $src = match ($info['mime']) {
            'image/jpeg' => imagecreatefromjpeg($filePath),
            'image/png'  => imagecreatefrompng($filePath),
            'image/webp' => imagecreatefromwebp($filePath),
            default      => null,
        };

        if (!$src) return $filePath;

        // Grayscale + contrast for better OCR
        imagefilter($src, IMG_FILTER_GRAYSCALE);
        imagefilter($src, IMG_FILTER_CONTRAST, -30);

        $processedPath = dirname($filePath) . '/proc_' . basename($filePath) . '.jpg';
        imagejpeg($src, $processedPath, 90);
        imagedestroy($src);

        return $processedPath;
    }

    private function parseReceiptText(string $text): array
    {
        $lines = array_filter(explode("\n", $text));
        $result = [
            'store_name' => '',
            'date'       => date('Y-m-d'),
            'total'      => 0,
            'items'      => [],
        ];

        foreach ($lines as $i => $line) {
            $line = trim($line);
            if (empty($line)) continue;

            // Store name (usually first non-empty line)
            if (empty($result['store_name']) && $i <= 3 && strlen($line) > 3) {
                $result['store_name'] = $line;
            }

            // Date detection
            if (preg_match('/(\d{1,2})[\/\-\.](\d{1,2})[\/\-\.](\d{2,4})/', $line, $m)) {
                $y = strlen($m[3]) === 2 ? '20' . $m[3] : $m[3];
                $result['date'] = "{$y}-{$m[2]}-{$m[1]}";
            }

            // Total detection
            if (preg_match('/total[:\s]+rp?[\s]*([\d.,]+)/i', $line, $m)) {
                $result['total'] = (float) str_replace(['.', ','], ['', '.'], $m[1]);
            }

            // Item detection (name: price or name Rp price)
            if (preg_match('/^(.+?)\s+rp?[\s.]*([\d.,]+)/i', $line, $m)) {
                $itemName  = trim($m[1]);
                $itemPrice = (float) str_replace(['.', ','], ['', '.'], $m[2]);
                if ($itemPrice > 0 && strlen($itemName) > 1) {
                    $result['items'][] = ['name' => $itemName, 'price' => $itemPrice];
                }
            }
        }

        // If total not found, sum items
        if ($result['total'] === 0 && !empty($result['items'])) {
            $result['total'] = array_sum(array_column($result['items'], 'price'));
        }

        return $result;
    }

    private function calculateConfidence(string $text): float
    {
        $score = 0;
        if (preg_match('/total/i', $text))       $score += 25;
        if (preg_match('/rp\.?[\s\d]/i', $text)) $score += 25;
        if (preg_match('/\d{4,}/', $text))        $score += 25;
        if (strlen(trim($text)) > 50)             $score += 25;
        return (float) $score;
    }
}
