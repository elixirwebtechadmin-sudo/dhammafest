<?php

namespace App\Controllers\Admin;

use App\Models\UserModel;

class Users extends AdminController
{
    public function index()
    {
        return $this->page('users', 'People', ['users' => model(UserModel::class)->orderBy('name')->findAll()]);
    }

    public function save()
    {
        $p     = $this->request->getPost(['name', 'email', 'password', 'role']);
        $rules = ['name' => 'required|max_length[100]', 'email' => 'required|valid_email|max_length[150]|is_unique[users.email]', 'password' => 'required|min_length[10]|max_length[72]', 'role' => 'in_list[admin,editor]'];

        if (! $this->validateData($p, $rules)) {
            return redirect()->back()->with('error', 'Enter a name, an email that is not already used, and a password of at least 10 characters.');
        }
        model(UserModel::class)->insert(['name' => $p['name'], 'email' => strtolower($p['email']), 'password_hash' => password_hash($p['password'], PASSWORD_DEFAULT), 'role' => $p['role']]);

        return redirect()->to(site_url('admin/users'))->with('notice', "{$p['name']} can now sign in.");
    }

    public function delete(int $id)
    {
        if ($id === (int) UserModel::$current['id']) {
            return redirect()->back()->with('error', 'You cannot remove your own account.');
        }
        model(UserModel::class)->delete($id);

        return redirect()->back()->with('notice', 'Account removed.');
    }
}
