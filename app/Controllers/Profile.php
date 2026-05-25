<?php

namespace App\Controllers;

class Profile extends BaseController
{
    public function index()
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('login');
        }

        $data = [
            'username' => session()->get('username'),
            'role' => session()->get('role'),
            'email' => session()->get('email'),
            'login_time' => session()->get('login_time'),
            'status_login' => 'Sudah Login'
        ];

        return view('profile', $data);
    }
}