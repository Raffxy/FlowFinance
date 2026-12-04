<?php

/**
 * FlowFinance - Auth Controller
 */

require_once __DIR__ . '/../../core/Controller.php';
require_once __DIR__ . '/../models/UserModel.php';
require_once __DIR__ . '/../helpers/Validator.php';

class AuthController extends Controller
{
    private UserModel $userModel;

    public function __construct()
    {
        parent::__construct();
        $this->userModel = new UserModel();
    }

    public function showLogin(): void
    {
        if (Session::isLoggedIn()) {
            $this->redirect(BASE_URL . '/dashboard');
        }
        $this->view('auth/login', [], 'auth');
    }

    public function login(): void
    {
        $this->validateCsrf();

        $email    = $this->input('email');
        $password = $_POST['password'] ?? '';
        $remember = isset($_POST['remember']);

        $validator = Validator::make($_POST, [
            'email'    => 'required|email',
            'password' => 'required|min:6',
        ]);

        if ($validator->fails()) {
            Session::flash('errors', $validator->errors());
            Session::flash('old', $_POST);
            $this->redirect(BASE_URL . '/login');
            return;
        }

        $user = $this->userModel->findByEmail($email);

        if (!$user || !password_verify($password, $user['password'])) {
            Session::flash('error', 'Email atau password salah.');
            Session::flash('old', ['email' => $email]);
            $this->redirect(BASE_URL . '/login');
            return;
        }

        if (!$user['is_active']) {
            Session::flash('error', 'Akun kamu dinonaktifkan. Hubungi admin.');
            $this->redirect(BASE_URL . '/login');
            return;
        }

        // Set session
        Session::set('user', [
            'id'                 => $user['id'],
            'name'               => $user['name'],
            'email'              => $user['email'],
            'role'               => $user['role'],
            'avatar'             => $user['avatar'],
            'theme'              => $user['theme'],
            'telegram_connected' => $user['telegram_connected'],
        ]);

        // Remember me
        if ($remember) {
            $token = Format::token(64);
            $this->userModel->update((int) $user['id'], ['remember_token' => $token]);
            setcookie('remember_token', $token, time() + (30 * 24 * 3600), '/', '', false, true);
        }

        $this->userModel->updateLastLogin((int) $user['id']);

        $redirect = $user['role'] === 'admin' ? BASE_URL . '/admin' : BASE_URL . '/dashboard';
        $this->redirect($redirect);
    }

    public function showRegister(): void
    {
        if (Session::isLoggedIn()) {
            $this->redirect(BASE_URL . '/dashboard');
        }
        $this->view('auth/register', [], 'auth');
    }

    public function register(): void
    {
        $this->validateCsrf();

        $validator = Validator::make($_POST, [
            'name'                  => 'required|min:2|max:100',
            'email'                 => 'required|email|max:150',
            'password'              => 'required|min:8|confirmed',
        ]);

        if ($validator->fails()) {
            Session::flash('errors', $validator->errors());
            Session::flash('old', $_POST);
            $this->redirect(BASE_URL . '/register');
            return;
        }

        // Check email unique
        if ($this->userModel->findByEmail($this->input('email'))) {
            Session::flash('errors', ['email' => ['Email sudah digunakan.']]);
            Session::flash('old', $_POST);
            $this->redirect(BASE_URL . '/register');
            return;
        }

        $userId = $this->userModel->create([
            'name'     => $this->input('name'),
            'email'    => $this->input('email'),
            'password' => password_hash($_POST['password'], PASSWORD_BCRYPT, ['cost' => 12]),
        ]);

        Session::flash('success', 'Akun berhasil dibuat! Silakan login. 🎉');
        $this->redirect(BASE_URL . '/login');
    }

    public function logout(): void
    {
        // Clear remember token cookie
        if (isset($_COOKIE['remember_token'])) {
            $userId = Session::userId();
            if ($userId) {
                $this->userModel->update($userId, ['remember_token' => null]);
            }
            setcookie('remember_token', '', time() - 3600, '/');
        }

        Session::destroy();
        $this->redirect(BASE_URL . '/login');
    }

    public function showForgotPassword(): void
    {
        $this->view('auth/forgot-password', [], 'auth');
    }

    public function forgotPassword(): void
    {
        $this->validateCsrf();

        $email = $this->input('email');
        $user  = $this->userModel->findByEmail($email);

        // Always show success (security)
        Session::flash('success', 'Jika email terdaftar, link reset akan dikirim.');

        if ($user) {
            $token   = Format::token(64);
            $expires = date('Y-m-d H:i:s', strtotime('+1 hour'));
            $this->userModel->update((int) $user['id'], [
                'reset_token'         => $token,
                'reset_token_expires' => $expires,
            ]);
            // In production: send email with reset link
            // For demo: store token in flash
            Session::flash('reset_link', BASE_URL . '/reset-password/' . $token);
        }

        $this->redirect(BASE_URL . '/forgot-password');
    }

    public function showResetPassword(string $token): void
    {
        $user = $this->userModel->findByResetToken($token);
        if (!$user) {
            Session::flash('error', 'Link reset tidak valid atau sudah kadaluarsa.');
            $this->redirect(BASE_URL . '/forgot-password');
            return;
        }
        $this->view('auth/reset-password', ['token' => $token], 'auth');
    }

    public function resetPassword(string $token): void
    {
        $this->validateCsrf();

        $user = $this->userModel->findByResetToken($token);
        if (!$user) {
            Session::flash('error', 'Link reset tidak valid atau sudah kadaluarsa.');
            $this->redirect(BASE_URL . '/forgot-password');
            return;
        }

        $validator = Validator::make($_POST, [
            'password' => 'required|min:8|confirmed',
        ]);

        if ($validator->fails()) {
            Session::flash('errors', $validator->errors());
            $this->redirect(BASE_URL . '/reset-password/' . $token);
            return;
        }

        $this->userModel->update((int) $user['id'], [
            'password'            => password_hash($_POST['password'], PASSWORD_BCRYPT, ['cost' => 12]),
            'reset_token'         => null,
            'reset_token_expires' => null,
        ]);

        Session::flash('success', 'Password berhasil direset! Silakan login. 🔐');
        $this->redirect(BASE_URL . '/login');
    }
}
