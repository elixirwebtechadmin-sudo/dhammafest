<?php

namespace App\Controllers\Admin;

use App\Models\UserModel;

class Account extends AdminController
{
    public function index()
    {
        $user = UserModel::$current;

        if ($this->request->is('post')) {
            $p = $this->request->getPost(['old', 'new', 'again']);

            if (! password_verify((string) $p['old'], $user['password_hash'])) {
                return redirect()->back()->with('error', 'The current password is not right.');
            }

            if (strlen((string) $p['new']) < 10 || strlen($p['new']) > 72 || $p['new'] !== $p['again']) {
                return redirect()->back()->with('error', 'Type the same new password twice, with at least 10 characters.');
            }
            $user['password_hash'] = password_hash($p['new'], PASSWORD_DEFAULT);
            model(UserModel::class)->update($user['id'], ['password_hash' => $user['password_hash']]);
            session()->regenerate(true);
            session()->set('user_fp', UserModel::fingerprint($user));

            return redirect()->back()->with('notice', 'Password changed. Other devices have been signed out.');
        }

        return $this->page('account', 'Your account', ['user' => $user]);
    }
}
