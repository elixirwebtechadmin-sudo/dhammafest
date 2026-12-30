<?php

namespace App\Models;

use CodeIgniter\Model;

/**
 * Programmes, reports, trustees, news and albums share one table. The fields of
 * each type are described in Config\ContentTypes and stored as JSON in `data`.
 */
class EntryModel extends Model
{
    protected $table         = 'entries';
    protected $allowedFields = ['type', 'slug', 'title', 'status', 'sort', 'entry_date', 'data'];
    protected $useTimestamps = true;
    protected $afterFind     = ['unpack'];

    protected function unpack(array $event): array
    {
        if (empty($event['data'])) {
            return $event;
        }

        $merge = static fn (array $row): array => array_merge(json_decode($row['data'] ?? '', true) ?: [], $row);

        $event['data'] = $event['singleton'] ? $merge($event['data']) : array_map($merge, $event['data']);

        return $event;
    }

    /** Published entries of a type in display order. */
    public function published(string $type, int $limit = 0): array
    {
        $this->where(['type' => $type, 'status' => 'published']);
        config('ContentTypes')->types[$type]['dated']
            ? $this->orderBy('entry_date', 'DESC')->orderBy('id', 'DESC')
            : $this->orderBy('sort')->orderBy('id');

        return $this->findAll($limit ?: null);
    }

    public function live(string $type, string $slug): ?array
    {
        return $this->where(['type' => $type, 'slug' => $slug, 'status' => 'published'])->first();
    }
}
