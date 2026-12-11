<?php

namespace App\Controllers;

use App\Models\UserModel;

class Login extends BaseController
{
    public function index()
    {
        helper('form');

        if (session()->get('isLoggedIn')) {
            return redirect()->to('/news');
        }

        return view('templates/header', [
            'title' => 'Login',
        ])
        . view('auth/login')
        . view('templates/footer');
    }

    public function authenticate()
    {
        helper('form');

        $rules = [
            'email'    => 'required|valid_email',
            'password' => 'required',
        ];

        if (! $this->validate($rules)) {
            return view('templates/header', [
                'title' => 'Login',
            ])
            . view('auth/login')
            . view('templates/footer');
        }

        $email    = trim((string) $this->request->getPost('email'));
        $password = (string) $this->request->getPost('password');

        $model = new UserModel();
        $user  = $model->where('email', $email)->first();

        if (! $user || ! password_verify($password, $user['password'])) {
            return redirect()->to('/login')
                ->withInput()
                ->with('error', 'Invalid email or password.');
        }

        session()->regenerate();
        session()->set([
            'user_id'    => $user['id'],
            'user_name'  => $user['name'],
            'user_email' => $user['email'],
            'isLoggedIn' => true,
        ]);

        return redirect()->to('/news')
            ->with('success', 'Welcome back, ' . $user['name'] . '!');
    }

    public function logout()
    {
        session()->remove(['user_id', 'user_name', 'user_email', 'isLoggedIn']);
        session()->regenerate(true);

        return redirect()->to('/news')
            ->with('success', 'You have been logged out.');
    }
}
