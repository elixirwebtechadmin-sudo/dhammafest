<?php

namespace App\Controllers;

use App\Database\Seeds\TrustSeeder;
use App\Models\UserModel;
use Config\Database;

/** One-time setup in the browser. The Installed filter closes it once setup has finished. */
class Install extends BaseController
{
    public function index()
    {
        $checks = [
            'PHP 8.2 or newer (this server has ' . PHP_VERSION . ')'      => PHP_VERSION_ID >= 80200,
            'PHP extensions: intl, mbstring, dom, fileinfo, gd'           => extension_loaded('intl') && extension_loaded('mbstring') && extension_loaded('dom') && extension_loaded('fileinfo') && extension_loaded('gd'),
            'The folder writable/ can be written to'                      => is_writable(WRITEPATH),
            'The folder public/uploads/ can be written to'                => is_writable(FCPATH . 'uploads'),
        ];
        $old   = $this->request->getPost() ?: ['driver' => extension_loaded('mysqli') ? 'MySQLi' : 'SQLite3', 'hostname' => 'localhost'];
        $error = '';

        if ($this->request->is('post')) {
            $error = $this->install($checks);

            if ($error === '') {
                return redirect()->to(site_url('admin/login'))->with('notice', 'The site is ready. Sign in with the email and password you just chose.');
            }
        }

        return view('install/index', compact('checks', 'old', 'error'));
    }

    private function install(array $checks): string
    {
        if (in_array(false, $checks, true)) {
            return 'Fix the items marked “Missing” first, then try again.';
        }
        $post = $this->request->getPost();

        if (! $this->validateData($post, ['name' => 'required|max_length[100]', 'email' => 'required|valid_email|max_length[150]', 'password' => 'required|min_length[10]|max_length[72]'])) {
            return 'Enter your name, a valid email, and a password of at least 10 characters.';
        }

        if ($post['password'] !== ($post['password2'] ?? '')) {
            return 'The two passwords are different. Type them again.';
        }

        $address = rtrim(trim((string) ($post['address'] ?? '')), '/') . '/';

        if (! preg_match('#^https?://[a-z0-9.\-]+(:\d+)?(/[\w\-./]*)?$#i', $address)) {
            return 'Check the website address. It should look like https://www.example.org.';
        }

        if (($post['driver'] ?? '') === 'SQLite3') {
            $db = ['DBDriver' => 'SQLite3', 'database' => WRITEPATH . 'site-' . bin2hex(random_bytes(6)) . '.db', 'foreignKeys' => true, 'busyTimeout' => 3000];
        } else {
            $db = ['DBDriver' => 'MySQLi', 'hostname' => trim($post['hostname'] ?? 'localhost'), 'username' => trim($post['username'] ?? ''), 'password' => $post['db_password'] ?? '', 'database' => trim($post['database'] ?? '')];

            if ($db['username'] === '' || $db['database'] === '') {
                return 'Enter the database name and the database user.';
            }
        }

        // Make these details the default connection for the rest of this request.
        $config          = config(Database::class);
        $config->default = array_merge($config->default, $db, ['DBDebug' => true]);

        try {
            $conn = Database::connect('default');
            $conn->initialize();

            // Two people finishing setup at once, or an older site in the same database.
            if ($conn->tableExists('users') && $conn->table('users')->countAllResults()) {
                return 'This database already holds a site. Choose an empty database.';
            }
            service('migrations')->setSilent(false)->latest();
            (new TrustSeeder($config))->run();
            model(UserModel::class)->insert(['name' => $post['name'], 'email' => strtolower($post['email']), 'password_hash' => password_hash($post['password'], PASSWORD_DEFAULT), 'role' => 'admin']);
        } catch (\Throwable $e) {
            log_message('error', 'Install failed: ' . $e->getMessage());

            return $db['DBDriver'] === 'MySQLi'
                ? 'The database could not be set up. Check the database name, user and password in your hosting panel, and that the user has all privileges on it.'
                : 'The database file could not be created. Check that writable/ can be written to.';
        }
        $saved = "<?php\n\n// Written by the installer. Keep this file private.\nreturn " . var_export(['installed' => true, 'baseURL' => $address, 'db' => $db], true) . ";\n";

        if (file_put_contents(WRITEPATH . 'site-config.php', $saved, LOCK_EX) === false) {
            return 'The settings file could not be saved. Check that writable/ can be written to.';
        }
        @chmod(WRITEPATH . 'site-config.php', 0600);

        if (function_exists('opcache_invalidate')) {
            @opcache_invalidate(WRITEPATH . 'site-config.php', true);
        }

        return '';
    }
}
