<?php

namespace App\Controllers;

class Login extends BaseController
{
    public function index()
    {
        return view('templates/header', [
            'title' => 'Login'
        ])
        . view('auth/login')
        . view('templates/footer');
    }
}