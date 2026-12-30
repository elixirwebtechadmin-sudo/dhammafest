<?php

use App\Libraries\HtmlCleaner;
use App\Libraries\Motifs;
use App\Models\SettingModel;

function setting(string $name, string $default = ''): string
{
    $value = SettingModel::all()[$name] ?? '';

    return $value === '' || $value === null ? $default : (string) $value;
}

/** Saved links are site-relative ("/about"). Unsafe schemes such as javascript: become "#". */
function link_to_url(?string $url): string
{
    $url = trim((string) $url);

    if ($url === '' || $url[0] === '#') {
        return $url ?: '#';
    }

    if ($url[0] === '/' && ! str_starts_with($url, '//')) {
        return base_url(ltrim($url, '/'));
    }

    if (preg_match('#^(https?://|mailto:|tel:|upi:)#i', $url)) {
        return $url;
    }

    return preg_match('#^[a-z0-9][a-z0-9\-/]*$#i', $url) ? base_url($url) : '#';
}

/** Address of an uploaded file, stored as "uploads/2026/name.jpg". */
function media_url(?string $path): string
{
    return $path && preg_match('#^uploads/[\w\-./]+$#', $path) && ! str_contains($path, '..') ? base_url($path) : '';
}

function asset_url(string $file): string
{
    return base_url('assets/' . $file) . '?v=' . @filemtime(FCPATH . 'assets/' . $file);
}

function rich(?string $html): string
{
    return HtmlCleaner::output((string) $html);
}

function motif(?string $name, string $class = ''): string
{
    return Motifs::svg((string) $name, $class);
}

function nice_date(?string $date): string
{
    return $date ? date('j F Y', strtotime($date)) : '';
}

/** Buttons used by several blocks. $ed marks text the builder can edit in place. */
function buttons(array $buttons, ?callable $ed = null): string
{
    $html = '';

    foreach ($buttons as $i => $b) {
        if (($b['label'] ?? '') === '') {
            continue;
        }
        $style = in_array($b['style'] ?? '', ['solid', 'line'], true) ? $b['style'] : 'solid';
        $html .= '<a class="btn btn-' . $style . '" href="' . esc(link_to_url($b['url'] ?? ''), 'attr') . '"'
            . ($ed ? $ed("buttons.{$i}.label") : '') . '>' . esc($b['label']) . '</a>';
    }

    return $html ? '<div class="btns">' . $html . '</div>' : '';
}

/** Menu entries, leaving out News and Gallery while they are empty. */
function site_menu(): array
{
    $menu = json_decode(setting('menu', '[]'), true) ?: [];

    foreach (['/news' => 'post', '/gallery' => 'album'] as $url => $type) {
        if (! model(App\Models\EntryModel::class)->where(['type' => $type, 'status' => 'published'])->countAllResults()) {
            $menu = array_filter($menu, static fn ($m) => ($m['url'] ?? '') !== $url);
        }
    }

    return array_values($menu);
}
