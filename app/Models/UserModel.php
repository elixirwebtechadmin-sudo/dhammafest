<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table         = 'users';
    protected $allowedFields = ['name', 'email', 'password_hash', 'role', 'last_login'];
    protected $useTimestamps = true;

    /** The signed-in user, set by the AdminAuth filter. */
    public static ?array $current = null;

    public static function fingerprint(array $user): string
    {
        return hash('sha256', $user['password_hash']);
    }

    public static function isAdmin(): bool
    {
        return (self::$current['role'] ?? '') === 'admin';
    }
}
