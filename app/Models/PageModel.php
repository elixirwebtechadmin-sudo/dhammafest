<?php

namespace App\Models;

use CodeIgniter\Model;

/**
 * A page keeps two copies of its sections: `draft` is what the builder edits,
 * `live` is what visitors see. Publishing copies draft to live.
 */
class PageModel extends Model
{
    protected $table         = 'pages';
    protected $allowedFields = ['slug', 'title', 'description', 'draft', 'live', 'version', 'published_at'];
    protected $useTimestamps = true;

    public const RESERVED = ['admin', 'install', 'assets', 'uploads', 'form', 'sitemap.xml', 'robots.txt', 'index.php'];
}
