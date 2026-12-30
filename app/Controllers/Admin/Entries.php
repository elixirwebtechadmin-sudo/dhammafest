<?php

namespace App\Controllers\Admin;

use App\Libraries\Blocks;
use App\Models\EntryModel;
use CodeIgniter\Exceptions\PageNotFoundException;

/** One screen for every content type in Config\ContentTypes. */
class Entries extends AdminController
{
    public function index(string $type)
    {
        $def   = $this->type($type);
        $model = model(EntryModel::class)->where('type', $type);
        $def['dated'] ? $model->orderBy('entry_date', 'DESC')->orderBy('id', 'DESC') : $model->orderBy('sort')->orderBy('id');

        return $this->page('entries', $def['many'], ['type' => $type, 'def' => $def, 'entries' => $model->findAll()]);
    }

    public function edit(string $type, int $id = 0)
    {
        $def   = $this->type($type);
        $model = model(EntryModel::class);
        $entry = $id ? ($model->where('type', $type)->find($id) ?? throw PageNotFoundException::forPageNotFound()) : ['title' => '', 'slug' => '', 'status' => 'published', 'entry_date' => date('Y-m-d')];

        if ($this->request->is('post')) {
            $title = mb_substr(trim((string) $this->request->getPost('title')), 0, 150);

            if ($title === '') {
                return redirect()->back()->with('error', "Enter the {$def['titleLabel']}.");
            }
            $data = Blocks::cleanFields($def['fields'], json_decode((string) $this->request->getPost('data'), true) ?: []);
            $date = (string) $this->request->getPost('entry_date');
            $slug = $this->slug((string) $this->request->getPost('slug'), $title, static fn ($s) => model(EntryModel::class)->where(['type' => $type, 'slug' => $s, 'id !=' => $id])->countAllResults() > 0);
            $row  = [
                'type' => $type, 'title' => $title, 'slug' => $slug, 'status' => $this->request->getPost('status') === 'draft' ? 'draft' : 'published',
                'entry_date' => $def['dated'] ? (preg_match('/^\d{4}-\d\d-\d\d$/', $date) ? $date : date('Y-m-d')) : null,
                'data' => json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_INVALID_UTF8_SUBSTITUTE),
            ];

            if ($id) {
                model(EntryModel::class)->update($id, $row);
            } else {
                $last = model(EntryModel::class)->where('type', $type)->selectMax('sort')->asArray()->first();
                $id   = model(EntryModel::class)->insert($row + ['sort' => (int) ($last['sort'] ?? 0) + 1]);
            }

            return redirect()->to(site_url("admin/content/{$type}/{$id}"))->with('notice', 'Saved.');
        }
        $view = $id && $def['path'] && $entry['status'] === 'published' ? site_url("{$def['path']}/{$entry['slug']}") : '';

        return $this->page('entry', $id ? $entry['title'] : 'New ' . lcfirst($def['one']), [
            'type' => $type, 'def' => $def, 'entry' => $entry, 'id' => $id, 'view' => $view,
            'form' => ['fields' => self::forBrowser($def['fields']), 'data' => (object) array_intersect_key($entry, $def['fields'])] + $this->fieldSupport(),
        ]);
    }

    public function delete(string $type, int $id)
    {
        $def = $this->type($type);
        model(EntryModel::class)->where('type', $type)->delete($id);

        return redirect()->to(site_url("admin/content/{$type}"))->with('notice', "{$def['one']} deleted.");
    }

    public function order(string $type)
    {
        $this->type($type);

        foreach ((json_decode((string) $this->request->getBody(), true)['ids'] ?? []) as $i => $id) {
            model(EntryModel::class)->where('type', $type)->update((int) $id, ['sort' => $i + 1]);
        }

        return $this->response->setJSON(['ok' => true]);
    }

    private function type(string $type): array
    {
        return config('ContentTypes')->types[$type] ?? throw PageNotFoundException::forPageNotFound();
    }
}
