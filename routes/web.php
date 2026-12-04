<?php

/**
 * FlowFinance - Web Routes
 */

// ========================
// AUTH ROUTES
// ========================
$router->get('/login',    'AuthController@showLogin');
$router->post('/login',   'AuthController@login');
$router->get('/register', 'AuthController@showRegister');
$router->post('/register','AuthController@register');
$router->get('/logout',   'AuthController@logout');
$router->get('/forgot-password',  'AuthController@showForgotPassword');
$router->post('/forgot-password', 'AuthController@forgotPassword');
$router->get('/reset-password/{token}',  'AuthController@showResetPassword');
$router->post('/reset-password/{token}', 'AuthController@resetPassword');

// ========================
// DASHBOARD
// ========================
$router->get('/',          'DashboardController@index');
$router->get('/dashboard', 'DashboardController@index');
$router->get('/api/dashboard/stats',   'DashboardController@apiStats');
$router->get('/api/dashboard/chart',   'DashboardController@apiChart');

// ========================
// INCOME (Pemasukan)
// ========================
$router->get('/income',         'TransactionController@income');
$router->post('/income/store',  'TransactionController@store');
$router->post('/income/update', 'TransactionController@update');
$router->post('/income/delete', 'TransactionController@delete');
$router->get('/api/income',     'TransactionController@apiList');

// ========================
// EXPENSE (Pengeluaran)
// ========================
$router->get('/expense',         'TransactionController@expense');
$router->post('/expense/store',  'TransactionController@storeExpense');
$router->post('/expense/update', 'TransactionController@update');
$router->post('/expense/delete', 'TransactionController@delete');
$router->get('/api/expense',     'TransactionController@apiExpenseList');
$router->get('/api/transaction/{id}', 'TransactionController@apiGet');

// ========================
// SAVINGS GOALS
// ========================
$router->get('/savings',                'SavingsController@index');
$router->post('/savings/store',         'SavingsController@store');
$router->post('/savings/update',        'SavingsController@update');
$router->post('/savings/delete',        'SavingsController@delete');
$router->post('/savings/add-progress',  'SavingsController@addProgress');
$router->get('/api/savings',            'SavingsController@apiList');
$router->get('/api/savings/{id}',       'SavingsController@apiGet');

// ========================
// SPENDING LIMITS
// ========================
$router->get('/limits',          'LimitController@index');
$router->post('/limits/store',   'LimitController@store');
$router->post('/limits/update',  'LimitController@update');
$router->post('/limits/delete',  'LimitController@delete');
$router->get('/api/limits',      'LimitController@apiList');

// ========================
// OCR - SCAN RECEIPT
// ========================
$router->get('/ocr',            'OCRController@index');
$router->post('/ocr/upload',    'OCRController@upload');
$router->post('/ocr/save',      'OCRController@save');
$router->get('/api/ocr/{id}',   'OCRController@apiGet');

// ========================
// ANALYTICS
// ========================
$router->get('/analytics',            'AnalyticsController@index');
$router->get('/api/analytics/monthly','AnalyticsController@apiMonthly');
$router->get('/api/analytics/category','AnalyticsController@apiCategory');
$router->get('/api/analytics/insight', 'AnalyticsController@apiInsight');

// ========================
// NOTIFICATIONS
// ========================
$router->get('/api/notifications',         'NotificationController@apiList');
$router->post('/notifications/mark-read',  'NotificationController@markRead');

// ========================
// TELEGRAM
// ========================
$router->get('/telegram',              'TelegramController@index');
$router->post('/telegram/connect',     'TelegramController@connect');
$router->post('/telegram/disconnect',  'TelegramController@disconnect');
$router->post('/telegram/test',        'TelegramController@sendTest');

// ========================
// PROFILE / SETTINGS
// ========================
$router->get('/profile',               'ProfileController@index');
$router->post('/profile/update',       'ProfileController@update');
$router->post('/profile/change-password', 'ProfileController@changePassword');
$router->post('/profile/toggle-theme', 'ProfileController@toggleTheme');

// ========================
// ADMIN PANEL
// ========================
$router->get('/admin',              'AdminController@index');
$router->get('/admin/users',        'AdminController@users');
$router->get('/admin/transactions', 'AdminController@transactions');
$router->get('/admin/ocr',          'AdminController@ocr');
$router->get('/admin/settings',     'AdminController@settings');
$router->post('/admin/settings/save','AdminController@saveSettings');
$router->post('/admin/user/toggle', 'AdminController@toggleUser');
$router->get('/api/admin/stats',    'AdminController@apiStats');
