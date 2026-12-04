<?php

namespace App\Controllers;

use App\Models\UserModel;

class Auth extends BaseController
{
    public function index()
    {
        if (session()->get('admin_logged_in')) {
            return redirect()->to('dashboard');
        }
        // Officer names and photos are available only after authentication.
        return view('auth/login');
    }

    public function login()
    {
        if (!service('throttler')->check('web-login-' . hash('sha256', $this->request->getIPAddress()), 10, MINUTE)) {
            return redirect()->back()->with('error', 'Too many attempts. Try again in a minute.');
        }
        $email = $this->request->getPost('email');
        $password = $this->request->getPost('password');
        $user = is_string($email) && is_string($password)
            ? (new UserModel())->verifyUser(trim($email), $password) : false;
        if (!$user) {
            return redirect()->back()->with('error', 'Invalid email or password.');
        }
        session()->regenerate(true);
        session()->set([
            'admin_logged_in' => true, 'user_id' => $user['id'], 'admin_id' => $user['id'],
            'user_name' => $user['name'], 'user_position' => $user['position'],
        ]);
        return redirect()->to('dashboard');
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/');
    }
}
