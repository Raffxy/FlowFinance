<?php

/**
 * FlowFinance - Savings Controller
 */

require_once __DIR__ . '/../../core/Controller.php';
require_once __DIR__ . '/../models/SavingsGoalModel.php';
require_once __DIR__ . '/../models/NotificationModel.php';
require_once __DIR__ . '/../helpers/Validator.php';

class SavingsController extends Controller
{
    private SavingsGoalModel  $savingsModel;
    private NotificationModel $notifModel;

    public function __construct()
    {
        parent::__construct();
        $this->savingsModel = new SavingsGoalModel();
        $this->notifModel   = new NotificationModel();
    }

    public function index(): void
    {
        $user   = $this->requireAuth();
        $userId = (int) $user['id'];
        $goals  = $this->savingsModel->getForUser($userId);

        $this->view('savings/index', [
            'user'      => $user,
            'goals'     => $goals,
            'pageTitle' => 'Savings Goals',
        ]);
    }

    public function store(): void
    {
        $user = $this->requireAuth();
        $this->validateCsrf();
        $userId = (int) $user['id'];

        $validator = Validator::make($_POST, [
            'title'         => 'required|min:2|max:100',
            'target_amount' => 'required|numeric|min_val:1000',
        ]);
        if ($validator->fails()) { $this->error($validator->firstError()); return; }

        $imagePath = null;
        if (!empty($_FILES['image']['name'])) {
            $imagePath = $this->uploadImage($_FILES['image'], 'savings');
            if (!$imagePath) { $this->error('Gagal upload gambar.'); return; }
        }

        $id = $this->savingsModel->create([
            'user_id'        => $userId,
            'title'          => $this->input('title'),
            'description'    => $this->input('description'),
            'image_path'     => $imagePath,
            'target_amount'  => (float) $_POST['target_amount'],
            'current_amount' => (float) ($_POST['initial_amount'] ?? 0),
            'deadline'       => $this->input('deadline') ?: null,
            'color'          => $this->input('color') ?: '#38BDF8',
            'icon'           => $this->input('icon') ?: '🎯',
        ]);

        $this->success('Target tabungan berhasil dibuat! 🎯', ['id' => $id]);
    }

    public function update(): void
    {
        $user = $this->requireAuth();
        $this->validateCsrf();
        $userId = (int) $user['id'];
        $id     = (int) ($_POST['id'] ?? 0);

        $goal = $this->savingsModel->findForUser($id, $userId);
        if (!$goal) { $this->error('Goal tidak ditemukan.', 404); return; }

        $data = [
            'title'         => $this->input('title'),
            'description'   => $this->input('description'),
            'target_amount' => (float) ($_POST['target_amount'] ?? $goal['target_amount']),
            'deadline'      => $this->input('deadline') ?: null,
            'color'         => $this->input('color') ?: $goal['color'],
            'icon'          => $this->input('icon') ?: $goal['icon'],
        ];

        if (!empty($_FILES['image']['name'])) {
            $imagePath = $this->uploadImage($_FILES['image'], 'savings');
            if ($imagePath) $data['image_path'] = $imagePath;
        }

        $this->savingsModel->update($id, $data);
        $this->success('Target tabungan berhasil diperbarui! ✅');
    }

    public function delete(): void
    {
        $user = $this->requireAuth();
        $this->validateCsrf();
        $userId = (int) $user['id'];
        $id     = (int) ($_POST['id'] ?? 0);

        $goal = $this->savingsModel->findForUser($id, $userId);
        if (!$goal) { $this->error('Goal tidak ditemukan.', 404); return; }

        $this->savingsModel->delete($id);
        $this->success('Target tabungan dihapus! 🗑️');
    }

    public function addProgress(): void
    {
        $user = $this->requireAuth();
        $this->validateCsrf();
        $userId = (int) $user['id'];
        $id     = (int) ($_POST['goal_id'] ?? 0);
        $amount = (float) ($_POST['amount'] ?? 0);
        $note   = (string) $this->input('note');
        $type   = in_array($_POST['type'] ?? '', ['deposit', 'withdraw']) ? $_POST['type'] : 'deposit';

        if ($amount <= 0) { $this->error('Jumlah tidak valid.'); return; }

        $goal = $this->savingsModel->findForUser($id, $userId);
        if (!$goal) { $this->error('Goal tidak ditemukan.', 404); return; }

        $this->savingsModel->addProgress($id, $userId, $amount, $note, $type);

        // Check if goal completed
        $updated = $this->savingsModel->find($id);
        $isCompleted = $updated && $updated['current_amount'] >= $updated['target_amount'];

        if ($isCompleted && $goal['status'] !== 'completed') {
            $this->notifModel->createNotification(
                $userId, 'savings_completed',
                "🎉 Target \"{$goal['title']}\" Tercapai!",
                "Selamat! Kamu berhasil mencapai target tabungan {$goal['title']}!",
                ['goal_id' => $id]
            );
        }

        $this->success(
            $type === 'deposit' ? 'Tabungan berhasil ditambahkan! 💰' : 'Penarikan berhasil! 💸',
            ['completed' => $isCompleted, 'current' => $updated['current_amount'] ?? 0]
        );
    }

    public function apiList(): void
    {
        $user   = $this->requireAuth();
        $goals  = $this->savingsModel->getForUser((int) $user['id']);
        $this->json(['success' => true, 'data' => $goals]);
    }

    public function apiGet(string $id): void
    {
        $user   = $this->requireAuth();
        $userId = (int) $user['id'];
        $goal   = $this->savingsModel->findForUser((int) $id, $userId);
        if (!$goal) { $this->error('Tidak ditemukan.', 404); return; }
        $history = $this->savingsModel->getHistory((int) $id, 10);
        $this->json(['success' => true, 'data' => $goal, 'history' => $history]);
    }

    private function uploadImage(array $file, string $folder): string|false
    {
        $config     = $this->config;
        $allowedExt = ['jpg', 'jpeg', 'png', 'webp', 'gif'];
        $ext        = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

        if (!in_array($ext, $allowedExt)) return false;
        if ($file['size'] > $config['upload']['max_size']) return false;

        $uploadDir  = ROOT_PATH . '/storage/' . $folder . '/';
        if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);

        $filename   = uniqid('img_', true) . '.' . $ext;
        $targetPath = $uploadDir . $filename;

        if (move_uploaded_file($file['tmp_name'], $targetPath)) {
            return $filename;
        }
        return false;
    }
}
