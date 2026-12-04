<?php

/**
 * FlowFinance - Analytics Controller
 */

require_once __DIR__ . '/../../core/Controller.php';
require_once __DIR__ . '/../models/TransactionModel.php';
require_once __DIR__ . '/../models/SavingsGoalModel.php';

class AnalyticsController extends Controller
{
    private TransactionModel $txModel;
    private SavingsGoalModel $savingsModel;

    public function __construct()
    {
        parent::__construct();
        $this->txModel      = new TransactionModel();
        $this->savingsModel = new SavingsGoalModel();
    }

    public function index(): void
    {
        $user = $this->requireAuth();
        $this->view('analytics/index', ['user' => $user, 'pageTitle' => 'Analytics & Insight']);
    }

    public function apiMonthly(): void
    {
        $user   = $this->requireAuth();
        $userId = (int) $user['id'];
        $data   = $this->txModel->getLast6MonthsChart($userId);
        $this->json(['success' => true, 'data' => $data]);
    }

    public function apiCategory(): void
    {
        $user   = $this->requireAuth();
        $userId = (int) $user['id'];
        $month  = (int) ($_GET['month'] ?? date('m'));
        $year   = (int) ($_GET['year']  ?? date('Y'));
        $data   = $this->txModel->getExpenseByCategory($userId, $month, $year);
        $this->json(['success' => true, 'data' => $data]);
    }

    public function apiInsight(): void
    {
        $user   = $this->requireAuth();
        $userId = (int) $user['id'];
        $month  = (int) date('m');
        $year   = (int) date('Y');

        $current  = $this->txModel->getMonthlySummary($userId, $month, $year);
        $prevMonth = $month === 1 ? 12 : $month - 1;
        $prevYear  = $month === 1 ? $year - 1 : $year;
        $previous = $this->txModel->getMonthlySummary($userId, $prevMonth, $prevYear);

        $categories = $this->txModel->getExpenseByCategory($userId, $month, $year);
        $topCategory = !empty($categories) ? $categories[0] : null;

        $expenseChange = $previous['expense'] > 0
            ? round((($current['expense'] - $previous['expense']) / $previous['expense']) * 100, 1)
            : 0;

        $totalSaved = $this->savingsModel->getTotalSaved($userId);

        $insights = [];

        if ($topCategory) {
            $insights[] = [
                'icon'  => '📊',
                'type'  => 'info',
                'title' => 'Pengeluaran Terbesar',
                'text'  => "Kategori <strong>{$topCategory['category']}</strong> jadi pengeluaran terbesarmu bulan ini: " . Format::rupiah((float)$topCategory['total']),
            ];
        }

        if ($expenseChange > 20) {
            $insights[] = [
                'icon'  => '📈',
                'type'  => 'warning',
                'title' => 'Pengeluaran Naik!',
                'text'  => "Pengeluaranmu naik <strong>{$expenseChange}%</strong> dibanding bulan lalu. Yuk lebih hemat! 💸",
            ];
        } elseif ($expenseChange < -10) {
            $insights[] = [
                'icon'  => '🎉',
                'type'  => 'success',
                'title' => 'Pengeluaran Turun!',
                'text'  => "Keren! Pengeluaranmu turun <strong>" . abs($expenseChange) . "%</strong> dibanding bulan lalu.",
            ];
        }

        $balance = $this->txModel->getTotalBalance($userId);
        if ($balance > 0) {
            $insights[] = [
                'icon'  => '💰',
                'type'  => 'success',
                'title' => 'Saldo Positif',
                'text'  => "Total saldo kamu " . Format::rupiah($balance) . ". Tetap semangat nabung! 🚀",
            ];
        }

        if ($totalSaved > 0) {
            $insights[] = [
                'icon'  => '🐷',
                'type'  => 'info',
                'title' => 'Progress Tabungan',
                'text'  => "Total tabungan kamu di semua goal: " . Format::rupiah($totalSaved),
            ];
        }

        $this->json([
            'success'       => true,
            'current'       => $current,
            'previous'      => $previous,
            'expense_change' => $expenseChange,
            'top_category'  => $topCategory,
            'total_saved'   => $totalSaved,
            'insights'      => $insights,
        ]);
    }
}
