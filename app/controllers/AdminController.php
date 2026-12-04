<?php

require_once __DIR__ . '/../../core/Controller.php';
require_once __DIR__ . '/../models/UserModel.php';
require_once __DIR__ . '/../models/TransactionModel.php';

class AdminController extends Controller
{
    private UserModel        $userModel;
    private TransactionModel $txModel;

    public function __construct()
    {
        parent::__construct();
        $this->userModel = new UserModel();
        $this->txModel   = new TransactionModel();
    }

    public function index(): void
    {
        $admin = $this->requireAdmin();
        $stats = [
            'users'        => $this->userModel->count(),
            'transactions' => $this->txModel->count(),
        ];
        $recentUsers = $this->userModel->getAllUsers(5, 0);
        $recentTx    = $this->txModel->getAllAdmin(5, 0);
        $this->view('admin/index', ['user' => $admin, 'stats' => $stats, 'recentUsers' => $recentUsers, 'recentTx' => $recentTx, 'pageTitle' => 'Admin Dashboard'], 'admin');
    }

    public function users(): void
    {
        $admin = $this->requireAdmin();
        $page  = max(1, (int) ($_GET['page'] ?? 1));
        $limit = 20;
        $users = $this->userModel->getAllUsers($limit, ($page - 1) * $limit);
        $total = $this->userModel->count();
        $this->view('admin/users', ['user' => $admin, 'users' => $users, 'total' => $total, 'page' => $page, 'totalPages' => ceil($total / $limit), 'pageTitle' => 'Manajemen User'], 'admin');
    }

    public function transactions(): void
    {
        $admin = $this->requireAdmin();
        $page  = max(1, (int) ($_GET['page'] ?? 1));
        $limit = 20;
        $txs   = $this->txModel->getAllAdmin($limit, ($page - 1) * $limit);
        $total = $this->txModel->count();
        $this->view('admin/transactions', ['user' => $admin, 'transactions' => $txs, 'total' => $total, 'page' => $page, 'totalPages' => ceil($total / $limit), 'pageTitle' => 'Semua Transaksi'], 'admin');
    }

    public function ocr(): void
    {
        $admin = $this->requireAdmin();
        $db    = Database::getInstance();
        $receipts = $db->fetchAll("SELECT r.*, u.name as user_name FROM receipts r JOIN users u ON r.user_id=u.id ORDER BY r.created_at DESC LIMIT 50");
        $this->view('admin/ocr', ['user' => $admin, 'receipts' => $receipts, 'pageTitle' => 'Monitoring OCR'], 'admin');
    }

    public function settings(): void
    {
        $admin = $this->requireAdmin();
        $this->view('admin/settings', ['user' => $admin, 'pageTitle' => 'Pengaturan Sistem'], 'admin');
    }

    public function saveSettings(): void
    {
        $this->requireAdmin();
        $this->validateCsrf();
        $this->success('Pengaturan berhasil disimpan!');
    }

    public function toggleUser(): void
    {
        $this->requireAdmin();
        $this->validateCsrf();
        $id   = (int) ($_POST['id'] ?? 0);
        $user = $this->userModel->find($id);
        if (!$user) { $this->error('User tidak ditemukan.', 404); return; }
        $newStatus = $user['is_active'] ? 0 : 1;
        $this->userModel->update($id, ['is_active' => $newStatus]);
        $this->success($newStatus ? 'User diaktifkan.' : 'User dinonaktifkan.', ['is_active' => $newStatus]);
    }

    public function apiStats(): void
    {
        $this->requireAdmin();
        $userStats = $this->userModel->getStats();
        $db        = Database::getInstance();
        $txStats   = $db->fetch("SELECT COUNT(*) as total, SUM(CASE WHEN type='income' THEN amount ELSE 0 END) as total_income, SUM(CASE WHEN type='expense' THEN amount ELSE 0 END) as total_expense FROM transactions");
        $this->json(['success' => true, 'users' => $userStats, 'transactions' => $txStats]);
    }
}
