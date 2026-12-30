<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\UserModel;

class Auth extends BaseController
{
    public function login()
    {
        if (session('user_id')) {
            return redirect()->to(site_url('admin'));
        }
        $email = strtolower(trim((string) $this->request->getPost('email')));
        $error = '';

        if ($this->request->is('post')) {
            $throttle = service('throttler');
            $allowed  = $throttle->check('login-ip-' . md5($this->request->getIPAddress()), 20, 15 * MINUTE)
                && $throttle->check('login-' . md5($email), 8, 15 * MINUTE);
            $user  = $allowed ? model(UserModel::class)->where('email', $email)->first() : null;
            // A made-up hash keeps the reply time the same for unknown emails.
            $hash  = $user['password_hash'] ?? '$2y$10$usesomesillystringfore7hnbRJHxXVLeakoG8K30oukPsA.ztMG';
            $match = password_verify((string) $this->request->getPost('password'), $hash);

            if ($user && $match) {
                if (password_needs_rehash($hash, PASSWORD_DEFAULT)) {
                    $user['password_hash'] = password_hash((string) $this->request->getPost('password'), PASSWORD_DEFAULT);
                }
                session()->regenerate(true);
                session()->set(['user_id' => $user['id'], 'user_fp' => UserModel::fingerprint($user)]);
                model(UserModel::class)->update($user['id'], ['last_login' => date('Y-m-d H:i:s'), 'password_hash' => $user['password_hash']]);

                return redirect()->to(site_url('admin'));
            }
            $error = $allowed ? 'That email and password do not match. Try again.' : 'Too many attempts. Wait 15 minutes, then try again.';
        }

        return view('admin/login', compact('email', 'error'));
    }

    public function logout()
    {
        session()->destroy();

        return redirect()->to(site_url('admin/login'));
    }
}
