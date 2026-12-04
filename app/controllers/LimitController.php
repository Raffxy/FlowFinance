<?php

/**
 * FlowFinance - Spending Limit Controller
 */

require_once __DIR__ . '/../../core/Controller.php';
require_once __DIR__ . '/../models/SpendingLimitModel.php';
require_once __DIR__ . '/../models/TransactionModel.php';
require_once __DIR__ . '/../helpers/Validator.php';

class LimitController extends Controller
{
    private SpendingLimitModel $limitModel;
    private TransactionModel   $txModel;

    private array $categories = ['Makanan','Transportasi','Hiburan','Belanja','Sekolah','Tagihan','Kesehatan','Lainnya'];

    public function __construct()
    {
        parent::__construct();
        $this->limitModel = new SpendingLimitModel();
        $this->txModel    = new TransactionModel();
    }

    public function index(): void
    {
        $user    = $this->requireAuth();
        $userId  = (int) $user['id'];
        $month   = (int) date('m');
        $year    = (int) date('Y');
        $limits  = $this->limitModel->getForUser($userId, $month, $year);

        // Attach spending data
        foreach ($limits as &$limit) {
            $spent          = $this->txModel->getCategorySpending($userId, $limit['category'], $month, $year);
            $limit['spent'] = $spent;
            $limit['percent'] = Format::percent($spent, $limit['limit_amount']);
        }

        $this->view('limits/index', [
            'user'       => $user,
            'limits'     => $limits,
            'categories' => $this->categories,
            'month'      => $month,
            'year'       => $year,
            'pageTitle'  => 'Budget & Limit',
        ]);
    }

    public function store(): void
    {
        $user = $this->requireAuth();
        $this->validateCsrf();
        $userId = (int) $user['id'];

        $validator = Validator::make($_POST, [
            'category'     => 'required',
            'limit_amount' => 'required|numeric|min_val:1000',
        ]);
        if ($validator->fails()) { $this->error($validator->firstError()); return; }

        $month = (int) date('m');
        $year  = (int) date('Y');

        // Check if limit already exists for this category/month
        $existing = $this->limitModel->findByCategory($userId, $this->input('category'), $month, $year);
        if ($existing) {
            $this->error('Limit untuk kategori ini sudah ada di bulan ini.'); return;
        }

        $id = $this->limitModel->create([
            'user_id'      => $userId,
            'category'     => $this->input('category'),
            'limit_amount' => (float) $_POST['limit_amount'],
            'period'       => 'monthly',
            'month'        => $month,
            'year'         => $year,
        ]);

        $this->success('Limit berhasil dibuat! 🎯', ['id' => $id]);
    }

    public function update(): void
    {
        $user = $this->requireAuth();
        $this->validateCsrf();
        $userId = (int) $user['id'];
        $id     = (int) ($_POST['id'] ?? 0);

        $limit = $this->limitModel->findForUser($id, $userId);
        if (!$limit) { $this->error('Limit tidak ditemukan.', 404); return; }

        $this->limitModel->update($id, [
            'limit_amount' => (float) ($_POST['limit_amount'] ?? $limit['limit_amount']),
        ]);
        $this->success('Limit berhasil diperbarui! ✅');
    }

    public function delete(): void
    {
        $user = $this->requireAuth();
        $this->validateCsrf();
        $userId = (int) $user['id'];
        $id     = (int) ($_POST['id'] ?? 0);

        $limit = $this->limitModel->findForUser($id, $userId);
        if (!$limit) { $this->error('Limit tidak ditemukan.', 404); return; }

        $this->limitModel->delete($id);
        $this->success('Limit dihapus! 🗑️');
    }

    public function apiList(): void
    {
        $user    = $this->requireAuth();
        $userId  = (int) $user['id'];
        $month   = (int) date('m');
        $year    = (int) date('Y');
        $limits  = $this->limitModel->getForUser($userId, $month, $year);
        foreach ($limits as &$limit) {
            $spent          = $this->txModel->getCategorySpending($userId, $limit['category'], $month, $year);
            $limit['spent'] = $spent;
            $limit['percent'] = Format::percent($spent, $limit['limit_amount']);
        }
        $this->json(['success' => true, 'data' => $limits]);
    }
}
