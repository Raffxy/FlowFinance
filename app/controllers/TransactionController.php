<?php

/**
 * FlowFinance - Transaction Controller (Income & Expense)
 */

require_once __DIR__ . '/../../core/Controller.php';
require_once __DIR__ . '/../models/TransactionModel.php';
require_once __DIR__ . '/../models/SpendingLimitModel.php';
require_once __DIR__ . '/../models/NotificationModel.php';
require_once __DIR__ . '/../helpers/Validator.php';

class TransactionController extends Controller
{
    private TransactionModel   $txModel;
    private SpendingLimitModel $limitModel;
    private NotificationModel  $notifModel;

    private array $incomeCategories = ['Gaji','Freelance','Uang Jajan','Jualan','Bonus','Lainnya'];
    private array $expenseCategories = ['Makanan','Transportasi','Hiburan','Belanja','Sekolah','Tagihan','Kesehatan','Lainnya'];

    public function __construct()
    {
        parent::__construct();
        $this->txModel    = new TransactionModel();
        $this->limitModel = new SpendingLimitModel();
        $this->notifModel = new NotificationModel();
    }

    public function income(): void
    {
        $user    = $this->requireAuth();
        $userId  = (int) $user['id'];
        $filters = [
            'type'      => 'income',
            'category'  => $_GET['category']  ?? '',
            'date_from' => $_GET['date_from']  ?? '',
            'date_to'   => $_GET['date_to']    ?? '',
            'search'    => $_GET['search']     ?? '',
        ];
        $page   = max(1, (int) ($_GET['page'] ?? 1));
        $limit  = 15;
        $offset = ($page - 1) * $limit;
        $total  = $this->txModel->countFiltered($userId, $filters);
        $transactions = $this->txModel->getFiltered($userId, $filters, $limit, $offset);

        $this->view('transactions/income', [
            'user'         => $user,
            'transactions' => $transactions,
            'filters'      => $filters,
            'categories'   => $this->incomeCategories,
            'total'        => $total,
            'page'         => $page,
            'totalPages'   => ceil($total / $limit),
            'pageTitle'    => 'Pemasukan',
        ]);
    }

    public function expense(): void
    {
        $user    = $this->requireAuth();
        $userId  = (int) $user['id'];
        $filters = [
            'type'      => 'expense',
            'category'  => $_GET['category']  ?? '',
            'date_from' => $_GET['date_from']  ?? '',
            'date_to'   => $_GET['date_to']    ?? '',
            'search'    => $_GET['search']     ?? '',
        ];
        $page   = max(1, (int) ($_GET['page'] ?? 1));
        $limit  = 15;
        $offset = ($page - 1) * $limit;
        $total  = $this->txModel->countFiltered($userId, $filters);
        $transactions = $this->txModel->getFiltered($userId, $filters, $limit, $offset);

        $this->view('transactions/expense', [
            'user'         => $user,
            'transactions' => $transactions,
            'filters'      => $filters,
            'categories'   => $this->expenseCategories,
            'total'        => $total,
            'page'         => $page,
            'totalPages'   => ceil($total / $limit),
            'pageTitle'    => 'Pengeluaran',
        ]);
    }

    public function store(): void
    {
        $user = $this->requireAuth();
        $this->validateCsrf();
        $userId = (int) $user['id'];

        $validator = Validator::make($_POST, [
            'category'         => 'required|in:Gaji,Freelance,Uang Jajan,Jualan,Bonus,Lainnya',
            'amount'           => 'required|numeric|min_val:1',
            'transaction_date' => 'required|date',
        ]);

        if ($validator->fails()) {
            $this->error($validator->firstError());
            return;
        }

        $id = $this->txModel->create([
            'user_id'          => $userId,
            'type'             => 'income',
            'category'         => $this->input('category'),
            'amount'           => (float) $_POST['amount'],
            'description'      => $this->input('description'),
            'transaction_date' => $this->input('transaction_date'),
        ]);

        $this->success('Pemasukan berhasil ditambahkan! 💰', ['id' => $id]);
    }

    public function storeExpense(): void
    {
        $user = $this->requireAuth();
        $this->validateCsrf();
        $userId = (int) $user['id'];
        $month  = (int) date('m');
        $year   = (int) date('Y');

        $validator = Validator::make($_POST, [
            'category'         => 'required',
            'amount'           => 'required|numeric|min_val:1',
            'transaction_date' => 'required|date',
        ]);

        if ($validator->fails()) {
            $this->error($validator->firstError());
            return;
        }

        $id = $this->txModel->create([
            'user_id'          => $userId,
            'type'             => 'expense',
            'category'         => $this->input('category'),
            'amount'           => (float) $_POST['amount'],
            'description'      => $this->input('description'),
            'transaction_date' => $this->input('transaction_date'),
        ]);

        // Check spending limits
        $this->checkSpendingLimits($userId, $this->input('category'), $month, $year);

        $this->success('Pengeluaran berhasil dicatat! 📝', ['id' => $id]);
    }

    public function update(): void
    {
        $user = $this->requireAuth();
        $this->validateCsrf();
        $userId = (int) $user['id'];
        $id     = (int) ($_POST['id'] ?? 0);

        $tx = $this->txModel->findForUser($id, $userId);
        if (!$tx) { $this->error('Transaksi tidak ditemukan.', 404); return; }

        $validator = Validator::make($_POST, [
            'amount'           => 'required|numeric|min_val:1',
            'transaction_date' => 'required|date',
        ]);
        if ($validator->fails()) { $this->error($validator->firstError()); return; }

        $this->txModel->update($id, [
            'category'         => $this->input('category'),
            'amount'           => (float) $_POST['amount'],
            'description'      => $this->input('description'),
            'transaction_date' => $this->input('transaction_date'),
        ]);

        $this->success('Transaksi berhasil diperbarui! ✅');
    }

    public function delete(): void
    {
        $user = $this->requireAuth();
        $this->validateCsrf();
        $userId = (int) $user['id'];
        $id     = (int) ($_POST['id'] ?? 0);

        $tx = $this->txModel->findForUser($id, $userId);
        if (!$tx) { $this->error('Transaksi tidak ditemukan.', 404); return; }

        $this->txModel->delete($id);
        $this->success('Transaksi berhasil dihapus! 🗑️');
    }

    public function apiGet(string $id): void
    {
        $user   = $this->requireAuth();
        $userId = (int) $user['id'];
        $tx     = $this->txModel->findForUser((int) $id, $userId);
        if (!$tx) { $this->error('Tidak ditemukan.', 404); return; }
        $this->json(['success' => true, 'data' => $tx]);
    }

    public function apiList(): void
    {
        $user   = $this->requireAuth();
        $userId = (int) $user['id'];
        $list   = $this->txModel->getFiltered($userId, ['type' => 'income'], 50, 0);
        $this->json(['success' => true, 'data' => $list]);
    }

    public function apiExpenseList(): void
    {
        $user   = $this->requireAuth();
        $userId = (int) $user['id'];
        $list   = $this->txModel->getFiltered($userId, ['type' => 'expense'], 50, 0);
        $this->json(['success' => true, 'data' => $list]);
    }

    private function checkSpendingLimits(int $userId, string $category, int $month, int $year): void
    {
        $limit = $this->limitModel->findByCategory($userId, $category, $month, $year);
        if (!$limit) return;

        $spent   = $this->txModel->getCategorySpending($userId, $category, $month, $year);
        $percent = Format::percent($spent, $limit['limit_amount']);

        if ($percent >= 100 && !$limit['notified_100']) {
            $this->notifModel->createNotification(
                $userId, 'limit_reached',
                "🚨 Limit {$category} Tercapai!",
                "Pengeluaran {$category} sudah mencapai limit Rp " . number_format($limit['limit_amount'], 0, ',', '.'),
                ['category' => $category, 'percent' => $percent]
            );
            $this->limitModel->markNotified((int) $limit['id'], '100');
        } elseif ($percent >= 80 && !$limit['notified_80']) {
            $this->notifModel->createNotification(
                $userId, 'limit_warning',
                "⚠️ Budget {$category} Hampir Habis",
                "Pengeluaran {$category} sudah {$percent}% dari limit.",
                ['category' => $category, 'percent' => $percent]
            );
            $this->limitModel->markNotified((int) $limit['id'], '80');
        }
    }
}
