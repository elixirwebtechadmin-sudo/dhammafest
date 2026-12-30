<?php

namespace App\Models;

use CodeIgniter\Model;

class MessageModel extends Model
{
    protected $table         = 'messages';
    protected $allowedFields = ['kind', 'name', 'email', 'phone', 'details', 'message', 'is_read'];
    protected $useTimestamps = true;
    protected $updatedField  = '';
}
