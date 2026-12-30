<?php

namespace App\Models;

use CodeIgniter\Model;

class MediaModel extends Model
{
    protected $table         = 'media';
    protected $allowedFields = ['path', 'name', 'mime', 'size', 'width', 'height', 'alt'];
    protected $useTimestamps = true;
    protected $updatedField  = '';
}
