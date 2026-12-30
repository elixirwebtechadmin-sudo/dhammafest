<?php

namespace App\Models;

use CodeIgniter\Model;

/** One row per publish, so an earlier version of a page can be brought back. */
class RevisionModel extends Model
{
    protected $table         = 'page_revisions';
    protected $allowedFields = ['page_id', 'blocks', 'user_name'];
    protected $useTimestamps = true;
    protected $updatedField  = '';

    public const KEEP = 20;

    public function record(int $pageId, string $blocks, string $userName): void
    {
        $this->insert(['page_id' => $pageId, 'blocks' => $blocks, 'user_name' => $userName]);
        $old = $this->where('page_id', $pageId)->orderBy('id', 'DESC')->findColumn('id') ?? [];

        if ($old = array_slice($old, self::KEEP)) {
            $this->delete($old);
        }
    }
}
