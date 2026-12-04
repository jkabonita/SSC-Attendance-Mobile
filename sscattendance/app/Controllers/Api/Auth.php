<?php

namespace App\Controllers\Api;

use App\Controllers\BaseController;
use App\Models\UserModel;
use CodeIgniter\API\ResponseTrait;

class Auth extends BaseController
{
    use ResponseTrait;

    public function login()
    {
        if (!service('throttler')->check('api-login-' . hash('sha256', $this->request->getIPAddress()), 10, MINUTE)) {
            return $this->fail('Too many attempts. Try again in a minute.', 429);
        }
        $data = $this->request->is('json') ? $this->request->getJSON(true) : $this->request->getPost();
        if (!is_array($data) || !is_string($data['email'] ?? null) || !is_string($data['password'] ?? null)) {
            return $this->fail('Email and password are required.', 400);
        }
        $email = trim($data['email']);
        if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($data['password']) > 1024) {
            return $this->fail('Enter a valid email and password.', 400);
        }
        $user = (new UserModel())->verifyUser($email, $data['password']);
        if (!$user) {
            return $this->fail('Invalid email or password.', 401);
        }
        unset($user['password']);
        return $this->respond(['user' => $user] + service('apiAuth')->issue(
            (int) $user['id'], ($data['remember'] ?? false) === true
        ));
    }

    public function me()
    {
        return $this->respond(['user' => service('apiAuth')->user]);
    }

    public function logout()
    {
        service('apiAuth')->revoke(substr($this->request->getHeaderLine('Authorization'), 7));
        return $this->respond(['success' => true]);
    }
}
