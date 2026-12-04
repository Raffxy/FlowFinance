<?php

/**
 * FlowFinance - Notification Controller
 */

require_once __DIR__ . '/../../core/Controller.php';
require_once __DIR__ . '/../models/NotificationModel.php';

class NotificationController extends Controller
{
    private NotificationModel $notifModel;

    public function __construct()
    {
        parent::__construct();
        $this->notifModel = new NotificationModel();
    }

    public function apiList(): void
    {
        $user   = $this->requireAuth();
        $userId = (int) $user['id'];
        $notifs = $this->notifModel->getForUser($userId, 20);
        $unread = $this->notifModel->countUnread($userId);
        $this->json(['success' => true, 'data' => $notifs, 'unread' => $unread]);
    }

    public function markRead(): void
    {
        $user = $this->requireAuth();
        $this->validateCsrf();
        $this->notifModel->markAllRead((int) $user['id']);
        $this->success('Semua notifikasi ditandai sudah dibaca.');
    }
}
