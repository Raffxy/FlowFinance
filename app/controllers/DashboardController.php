<?php

/**
 * FlowFinance - Dashboard Controller
 */

require_once __DIR__ . '/../../core/Controller.php';
require_once __DIR__ . '/../models/TransactionModel.php';
require_once __DIR__ . '/../models/SavingsGoalModel.php';
require_once __DIR__ . '/../models/SpendingLimitModel.php';
require_once __DIR__ . '/../models/NotificationModel.php';

class DashboardController extends Controller
{
    private TransactionModel  $txModel;
    private SavingsGoalModel  $savingsModel;
    private SpendingLimitModel $limitModel;
    private NotificationModel $notifModel;

    public function __construct()
    {
        parent::__construct();
        $this->txModel      = new TransactionModel();
        $this->savingsModel = new SavingsGoalModel();
        $this->limitModel   = new SpendingLimitModel();
        $this->notifModel   = new NotificationModel();
    }

    public function index(): void
    {
        $user = $this->requireAuth();

        $userId = (int) $user['id'];
        $month  = (int) date('m');
        $year   = (int) date('Y');

        $summary       = $this->txModel->getMonthlySummary($userId, $month, $year);
        $balance       = $this->txModel->getTotalBalance($userId);
        $recentTx      = $this->txModel->getRecent($userId, 8);
        $savingsGoals  = $this->savingsModel->getForUser($userId);
        $limits        = $this->limitModel->getForUser($userId, $month, $year);
        $unreadNotif   = $this->notifModel->countUnread($userId);

        // Calculate spending for each limit
        foreach ($limits as &$limit) {
            $spent = $this->txModel->getCategorySpending($userId, $limit['category'], $month, $year);
            $limit['spent']   = $spent;
            $limit['percent'] = Format::percent($spent, $limit['limit_amount']);
        }

        $this->view('dashboard/index', [
            'user'         => $user,
            'summary'      => $summary,
            'balance'      => $balance,
            'recentTx'     => $recentTx,
            'savingsGoals' => $savingsGoals,
            'limits'       => $limits,
            'unreadNotif'  => $unreadNotif,
            'month'        => $month,
            'year'         => $year,
            'pageTitle'    => 'Dashboard',
        ]);
    }

    public function apiStats(): void
    {
        $user   = $this->requireAuth();
        $userId = (int) $user['id'];
        $month  = (int) ($_GET['month'] ?? date('m'));
        $year   = (int) ($_GET['year']  ?? date('Y'));

        $summary = $this->txModel->getMonthlySummary($userId, $month, $year);
        $balance = $this->txModel->getTotalBalance($userId);

        $this->json([
            'balance'  => $balance,
            'income'   => $summary['income'],
            'expense'  => $summary['expense'],
            'savings'  => $balance - $summary['expense'],
        ]);
    }

    public function apiChart(): void
    {
        $user   = $this->requireAuth();
        $userId = (int) $user['id'];
        $month  = (int) ($_GET['month'] ?? date('m'));
        $year   = (int) ($_GET['year']  ?? date('Y'));

        $chartData  = $this->txModel->getLast6MonthsChart($userId);
        $categories = $this->txModel->getExpenseByCategory($userId, $month, $year);

        $this->json([
            'monthly'    => $chartData,
            'categories' => $categories,
        ]);
    }
}
