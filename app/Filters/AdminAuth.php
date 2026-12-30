<?php

namespace App\Filters;

use App\Models\UserModel;
use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

/** Requires a signed-in user. `admin:admin` also requires the admin role. */
class AdminAuth implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $id   = session('user_id');
        $user = $id ? model(UserModel::class)->find($id) : null;

        // A password change signs out every other session.
        if (! $user || ! hash_equals(UserModel::fingerprint($user), (string) session('user_fp'))) {
            session()->remove(['user_id', 'user_fp']);

            if ($request->isAJAX()) {
                return service('response')->setStatusCode(401)->setJSON(['error' => 'You have been signed out. Open the admin in a new tab, sign in, then try again.']);
            }

            return redirect()->to(site_url('admin/login'));
        }

        UserModel::$current = $user;

        if ($arguments && ! in_array($user['role'], $arguments, true)) {
            if ($request->isAJAX()) {
                return service('response')->setStatusCode(403)->setJSON(['error' => 'Only an administrator can do this.']);
            }

            return redirect()->to(site_url('admin'))->with('error', 'Only an administrator can open that page.');
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        $response->setHeader('Cache-Control', 'no-store');
    }
}
