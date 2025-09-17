<?php namespace App\Controllers;

use App\Models\UserModel;
use CodeIgniter\Controller;

class Auth extends Controller
{
    public function login()
    {
        echo view('layout/header');
        echo view('auth/login');
        echo view('layout/footer');
    }

    public function attempt()
    {
        $session = session();
        $email = $this->request->getPost('email');
        $password = $this->request->getPost('password');

        $userModel = new UserModel();
        $user = $userModel->where('email', $email)->first();

        if (!$user) {
            $session->setFlashdata('error', 'Email atau password salah');
            return redirect()->back()->withInput();
        }

        if (!password_verify($password, $user['password'])) {
            $session->setFlashdata('error', 'Email atau password salah');
            return redirect()->back()->withInput();
        }

        if (isset($user['is_active']) && $user['is_active'] == 0) {
            $session->setFlashdata('error', 'Akun dinonaktifkan');
            return redirect()->back()->withInput();
        }

        // set session
        $session->set([
            'isLoggedIn' => true,
            'id' => $user['id'],
            'name' => $user['name'],
            'email' => $user['email'],
            'role' => $user['role']
        ]);

        // update last_login
        $userModel->update($user['id'], ['last_login' => date('Y-m-d H:i:s')]);

        if ($user['role'] === 'admin') {
            return redirect()->to('/admin/dashboard');
        }
        return redirect()->to('/student/dashboard');
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/login');
    }
}
