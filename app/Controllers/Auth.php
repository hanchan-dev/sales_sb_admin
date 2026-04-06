<?php

namespace App\Controllers;

use App\Models\User;

class Auth extends BaseController
{
    // ────────────────────────────────────────────
    // Register
    // ────────────────────────────────────────────

    public function register()
    {
        if (session()->get('isLoggedIn')) {
            return redirect()->to(base_url('dashboard'));
        }
        return view('auth/register', ['title' => 'Register']);
    }

    public function doRegister()
    {
        $rules = [
            'first_name'      => 'required|min_length[2]|max_length[50]',
            'last_name'       => 'required|min_length[2]|max_length[50]',
            'email'           => 'required|valid_email|is_unique[users.email]',
            'password'        => 'required|min_length[6]',
            'password_confirm' => 'required|matches[password]',
        ];

        $messages = [
            'email'            => ['is_unique'  => 'Email sudah terdaftar.'],
            'password_confirm' => ['matches'    => 'Konfirmasi password tidak cocok.'],
        ];

        if (!$this->validate($rules, $messages)) {
            return redirect()->back()
                             ->withInput()
                             ->with('errors', $this->validator->getErrors());
        }

        $model = new User();
        $model->insert([
            'first_name' => $this->request->getPost('first_name'),
            'last_name'  => $this->request->getPost('last_name'),
            'username'   => $this->request->getPost('first_name') . ' ' . $this->request->getPost('last_name'),
            'email'      => $this->request->getPost('email'),
            'password'   => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT),
        ]);

        return redirect()->to(base_url('auth/login'))
                         ->with('success', 'Akun berhasil dibuat! Silakan login.');
    }

    // ────────────────────────────────────────────
    // Login
    // ────────────────────────────────────────────

    public function login()
    {
        if (session()->get('isLoggedIn')) {
            return redirect()->to(base_url('dashboard'));
        }
        return view('auth/login', ['title' => 'Login']);
    }

    public function doLogin()
    {
        $rules = [
            'email'    => 'required|valid_email',
            'password' => 'required',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()
                             ->withInput()
                             ->with('errors', $this->validator->getErrors());
        }

        $model = new User();
        $user  = $model->where('email', $this->request->getPost('email'))->first();

        if (!$user || !password_verify($this->request->getPost('password'), $user['password'])) {
            return redirect()->back()
                             ->withInput()
                             ->with('error', 'Email atau password salah.');
        }

        session()->set([
            'isLoggedIn' => true,
            'user_id'    => $user['id'],
            'username'   => $user['username'],
            'email'      => $user['email'],
        ]);

        return redirect()->to(base_url('dashboard'));
    }

    // ────────────────────────────────────────────
    // Logout
    // ────────────────────────────────────────────

    public function logout()
    {
        session()->destroy();
        return redirect()->to(base_url('auth/login'))
                         ->with('success', 'Kamu telah berhasil logout.');
    }

    // ────────────────────────────────────────────
    // Forgot Password (placeholder — bisa dikembangkan dengan email)
    // ────────────────────────────────────────────

    public function forgotPassword()
    {
        if (session()->get('isLoggedIn')) {
            return redirect()->to(base_url('dashboard'));
        }
        return view('auth/forgot-password', ['title' => 'Password Recovery']);
    }

    public function doForgotPassword()
    {
        // TODO: implementasi kirim email reset password
        // Untuk sekarang hanya tampilkan pesan sukses
        return redirect()->back()
                         ->with('success', 'Jika email terdaftar, link reset password akan dikirimkan.');
    }
}
