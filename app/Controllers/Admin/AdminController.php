<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Libraries\Motifs;
use App\Models\EntryModel;
use App\Models\MessageModel;
use App\Models\PageModel;
use Config\ContentTypes;

abstract class AdminController extends BaseController
{
    protected function page(string $view, string $title, array $data = []): string
    {
        return view('admin/' . $view, $data + ['title' => $title, 'unread' => model(MessageModel::class)->where('is_read', 0)->countAllResults()], ['saveData' => true]);
    }

    /** Field descriptions in the form the browser uses to draw inputs. */
    public static function forBrowser(array $fields): array
    {
        $out = [];

        foreach ($fields as $key => $f) {
            $field = ['type' => $f[0], 'label' => $f[1], 'help' => $f['help'] ?? '', 'default' => $f['default'] ?? null];

            if ($f[0] === 'select') {
                $field['options'] = config(ContentTypes::class)->options($f);
            } elseif ($f[0] === 'programme') {
                $field = ['type' => 'select', 'options' => ['' => 'None'] + array_column(model(EntryModel::class)->where('type', 'programme')->orderBy('sort')->findAll(), 'title', 'slug')] + $field;
            } elseif ($f[0] === 'list') {
                $field['fields'] = self::forBrowser($f['fields']);
            }

            // Keep the order of options: JSON objects with number-like keys would be re-sorted.
            if (isset($field['options'])) {
                $field['options'] = array_map(static fn ($k, $v) => [(string) $k, $v], array_keys($field['options']), $field['options']);
            }
            $out[$key] = $field;
        }

        return $out;
    }

    /** Shared data for pages that draw fields: addresses to suggest and the drawings. */
    protected function fieldSupport(): array
    {
        $links = array_map(static fn ($p) => ['url' => $p['slug'] === 'home' ? '/' : '/' . $p['slug'], 'title' => $p['title']], model(PageModel::class)->select('slug, title')->orderBy('title')->findAll());

        foreach (config(ContentTypes::class)->types as $type => $def) {
            foreach ($def['path'] ? model(EntryModel::class)->published($type) : [] as $e) {
                $links[] = ['url' => "/{$def['path']}/{$e['slug']}", 'title' => $def['one'] . ': ' . $e['title']];
            }
        }
        $motifs = [];

        foreach (Motifs::NAMES as $key => $name) {
            $motifs[$key] = ['name' => $name, 'svg' => Motifs::svg($key)];
        }

        return ['links' => $links, 'motifs' => $motifs, 'mediaList' => site_url('admin/media/list'), 'mediaUpload' => site_url('admin/media/upload'), 'base' => base_url()];
    }

    /** Turns a title into a free web address within a table. */
    protected function slug(string $wanted, string $fallback, callable $taken): string
    {
        $slug = mb_substr(url_title($wanted !== '' ? $wanted : $fallback, '-', true), 0, 100);
        // Titles written only in Hindi have no Latin letters to use.
        $slug = trim(preg_replace('/[^a-z0-9-]+/', '', $slug), '-') ?: 'item-' . substr(bin2hex(random_bytes(3)), 0, 5);
        $base = $slug;

        for ($i = 2; $taken($slug); $i++) {
            $slug = "{$base}-{$i}";
        }

        return $slug;
    }
}
