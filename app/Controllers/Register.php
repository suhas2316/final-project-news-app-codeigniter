<?php

namespace App\Controllers;

use App\Models\UserModel;

class Register extends BaseController
{
    public function index()
    {
        helper('form');

        if (session()->get('isLoggedIn')) {
            return redirect()->to('/news');
        }

        return view('templates/header', [
            'title' => 'Create Account'
        ])
        . view('auth/register')
        . view('templates/footer');
    }

    public function create()
    {
        helper('form');
        
        $rules = [
            'name' => 'required|min_length[3]|max_length[100]',
            'email' => 'required|valid_email|is_unique[users.email]',
            'password' => 'required|min_length[8]',
            'confirm_password' => 'required|matches[password]'
        ];

        if (! $this->validate($rules)) {
            return view('templates/header', [
                'title' => 'Create Account'
            ])
            . view('auth/register')
            . view('templates/footer');
        }

        $model = new UserModel();

        $model->save([
            'name' => trim((string) $this->request->getPost('name')),
            'email' => trim((string) $this->request->getPost('email')),
            'password' => password_hash(
                (string) $this->request->getPost('password'),
                PASSWORD_DEFAULT
            )
        ]);

        return redirect()->to('/login')
            ->with('success', 'Account created successfully. Please log in.');
    }
}