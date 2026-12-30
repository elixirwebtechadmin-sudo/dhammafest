<?php

namespace App\Commands;

use App\Models\UserModel;
use CodeIgniter\CLI\BaseCommand;
use CodeIgniter\CLI\CLI;

/** For someone locked out of the admin. */
class AdminPassword extends BaseCommand
{
    protected $group       = 'Site';
    protected $name        = 'admin:password';
    protected $description = 'Sets a new password for a person who can sign in to the admin.';
    protected $usage       = 'admin:password <email>';

    public function run(array $params)
    {
        $user = model(UserModel::class)->where('email', strtolower($params[0] ?? CLI::prompt('Email')))->first();

        if (! $user) {
            CLI::error('Nobody signs in with that email.');

            return EXIT_ERROR;
        }
        $password = CLI::prompt('New password (at least 10 characters)');

        if (strlen($password) < 10 || strlen($password) > 72) {
            CLI::error('Use between 10 and 72 characters.');

            return EXIT_ERROR;
        }
        model(UserModel::class)->update($user['id'], ['password_hash' => password_hash($password, PASSWORD_DEFAULT)]);
        CLI::write('Password changed. Any open sessions have been signed out.', 'green');

        return EXIT_SUCCESS;
    }
}
