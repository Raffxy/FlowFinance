<?php

require_once __DIR__ . '/../../core/Controller.php';
require_once __DIR__ . '/../models/UserModel.php';

class ProfileController extends Controller
{
    private UserModel $userModel;

    public function __construct()
    {
        parent::__construct();
        $this->userModel = new UserModel();
    }

    public function index(): void
    {
        $user     = $this->requireAuth();
        $userData = $this->userModel->find((int) $user['id']);
        $this->view('profile/index', ['user' => $user, 'userData' => $userData, 'pageTitle' => 'Profil & Pengaturan']);
    }

    public function update(): void
    {
        $user = $this->requireAuth();
        $this->validateCsrf();
        $userId = (int) $user['id'];

        $validator = Validator::make($_POST, ['name' => 'required|min:2|max:100', 'email' => 'required|email']);
        if ($validator->fails()) { $this->error($validator->firstError()); return; }

        $existing = $this->userModel->findByEmail($this->input('email'));
        if ($existing && (int) $existing['id'] !== $userId) { $this->error('Email sudah digunakan.'); return; }

        $data = ['name' => $this->input('name'), 'email' => $this->input('email')];

        if (!empty($_FILES['avatar']['name'])) {
            $avatarDir = ROOT_PATH . '/storage/avatars/';
            if (!is_dir($avatarDir)) mkdir($avatarDir, 0755, true);
            $ext      = pathinfo($_FILES['avatar']['name'], PATHINFO_EXTENSION);
            $filename = 'avatar_' . $userId . '_' . time() . '.' . $ext;
            if (move_uploaded_file($_FILES['avatar']['tmp_name'], $avatarDir . $filename)) {
                $data['avatar'] = $filename;
            }
        }

        $this->userModel->update($userId, $data);
        $sessionUser = Session::get('user');
        $sessionUser['name']  = $data['name'];
        $sessionUser['email'] = $data['email'];
        if (isset($data['avatar'])) $sessionUser['avatar'] = $data['avatar'];
        Session::set('user', $sessionUser);
        $this->success('Profil berhasil diperbarui! ✅');
    }

    public function changePassword(): void
    {
        $user = $this->requireAuth();
        $this->validateCsrf();
        $userId = (int) $user['id'];

        $validator = Validator::make($_POST, ['current_password' => 'required', 'password' => 'required|min:8|confirmed']);
        if ($validator->fails()) { $this->error($validator->firstError()); return; }

        $userData = $this->userModel->find($userId);
        if (!password_verify($_POST['current_password'], $userData['password'])) {
            $this->error('Password lama tidak sesuai.'); return;
        }
        $this->userModel->update($userId, ['password' => password_hash($_POST['password'], PASSWORD_BCRYPT, ['cost' => 12])]);
        $this->success('Password berhasil diubah! 🔐');
    }

    public function toggleTheme(): void
    {
        $user   = $this->requireAuth();
        $userId = (int) $user['id'];
        $theme  = ($_POST['theme'] ?? 'dark') === 'light' ? 'light' : 'dark';
        $this->userModel->update($userId, ['theme' => $theme]);
        $sessionUser          = Session::get('user');
        $sessionUser['theme'] = $theme;
        Session::set('user', $sessionUser);
        $this->json(['success' => true, 'theme' => $theme]);
    }
}
