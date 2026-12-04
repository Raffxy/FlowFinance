<?php

/**
 * FlowFinance - Telegram Controller
 */

require_once __DIR__ . '/../../core/Controller.php';
require_once __DIR__ . '/../models/UserModel.php';

class TelegramController extends Controller
{
    private UserModel $userModel;
    private array $telegramConfig;

    public function __construct()
    {
        parent::__construct();
        $this->userModel      = new UserModel();
        $this->telegramConfig = require __DIR__ . '/../../config/telegram.php';
    }

    public function index(): void
    {
        $user = $this->requireAuth();
        $connectToken = Format::token(16);
        if (!Session::get('telegram_connect_token')) {
            Session::set('telegram_connect_token', $connectToken);
            // Save token to DB
            $this->userModel->update((int) $user['id'], ['telegram_token' => $connectToken]);
        }
        $this->view('telegram/index', [
            'user'          => $user,
            'connectToken'  => Session::get('telegram_connect_token') ?? $connectToken,
            'botUrl'        => $this->telegramConfig['bot_url'],
            'pageTitle'     => 'Telegram Notification',
        ]);
    }

    public function connect(): void
    {
        $user = $this->requireAuth();
        $this->validateCsrf();
        $userId  = (int) $user['id'];
        $chatId  = trim($this->input('chat_id'));

        if (empty($chatId)) { $this->error('Chat ID tidak boleh kosong.'); return; }

        // Test send message
        $result = $this->sendMessage($chatId,
            "✅ *FlowFinance* terhubung!\n\nHalo " . $user['name'] . "! Kamu sekarang akan menerima notifikasi keuangan langsung di Telegram. 🚀"
        );

        if (!$result['ok']) {
            $errorMsg = $result['description'] ?? 'Network/cURL error';
            $this->error('Gagal: ' . $errorMsg); return;
        }

        $this->userModel->update($userId, [
            'telegram_chat_id'   => $chatId,
            'telegram_connected' => 1,
        ]);

        // Update session
        $sessionUser = Session::get('user');
        $sessionUser['telegram_connected'] = 1;
        Session::set('user', $sessionUser);

        $this->success('Telegram berhasil terhubung! 🎉');
    }

    public function disconnect(): void
    {
        $user = $this->requireAuth();
        $this->validateCsrf();
        $userId = (int) $user['id'];

        $this->userModel->update($userId, [
            'telegram_chat_id'   => null,
            'telegram_connected' => 0,
            'telegram_token'     => null,
        ]);

        $sessionUser = Session::get('user');
        $sessionUser['telegram_connected'] = 0;
        Session::set('user', $sessionUser);
        Session::forget('telegram_connect_token');

        $this->success('Telegram berhasil diputus.');
    }

    public function sendTest(): void
    {
        $user = $this->requireAuth();
        $this->validateCsrf();
        $userId = (int) $user['id'];

        $userData = $this->userModel->find($userId);
        if (!$userData || !$userData['telegram_chat_id']) {
            $this->error('Telegram belum terhubung.'); return;
        }

        $result = $this->sendMessage($userData['telegram_chat_id'],
            "🧪 *Test Notifikasi FlowFinance*\n\nHai " . $user['name'] . "! Ini adalah pesan test.\n\n💰 Saldo: Rp 1.500.000\n📊 Pengeluaran bulan ini: Rp 750.000\n\n_FlowFinance - Smart Personal Finance_ 🚀"
        );

        if ($result['ok']) {
            $this->success('Pesan test berhasil dikirim! Cek Telegram kamu. 📱');
        } else {
            $this->error('Gagal mengirim pesan. Coba reconnect.');
        }
    }

    public static function send(string $chatId, string $message): array
    {
        $config = require __DIR__ . '/../../config/telegram.php';
        $url    = $config['api_base'] . $config['bot_token'] . '/sendMessage';
        $data   = [
            'chat_id'    => $chatId,
            'text'       => $message,
            'parse_mode' => 'Markdown',
        ];

        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_POST           => true,
            CURLOPT_POSTFIELDS     => json_encode($data),
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPHEADER     => ['Content-Type: application/json'],
            CURLOPT_TIMEOUT        => 10,
            CURLOPT_SSL_VERIFYPEER => false,
            CURLOPT_SSL_VERIFYHOST => 0,
        ]);
        $response = curl_exec($ch);
        
        // Log error if curl fails completely
        if ($response === false) {
            error_log('Telegram cURL Error: ' . curl_error($ch));
        }
        
        curl_close($ch);

        return json_decode($response, true) ?? ['ok' => false];
    }

    private function sendMessage(string $chatId, string $message): array
    {
        return self::send($chatId, $message);
    }
}
