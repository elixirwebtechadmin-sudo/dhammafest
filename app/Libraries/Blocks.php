<?php

namespace App\Libraries;

use App\Models\EntryModel;
use Config\ContentTypes;

/**
 * The sections offered by the page builder.
 *
 * To add one: describe it here, then create app/Views/site/blocks/<name>.php.
 * Field: [type, label, extras]. Types: text, textarea, rich, image, url, select, motif, toggle, number, list.
 * In a view, `$ed('field')` marks a plain-text element as editable directly on the page.
 */
class Blocks
{
    public static function definitions(): array
    {
        $colour  = ['select', 'Background', 'options' => ['plain' => 'Lime white', 'tint' => 'Pale wash', 'wall' => 'Wall paint', 'dado' => 'Dado (dark band)', 'stripe' => 'Turmeric yellow'], 'default' => 'plain'];
        $heading = ['text', 'Heading'];
        $intro   = ['textarea', 'Text'];
        $buttons = ['list', 'Buttons', 'fields' => [
            'label' => ['text', 'Button text'], 'url' => ['url', 'Goes to'],
            'style' => ['select', 'Style', 'options' => ['solid' => 'Filled', 'line' => 'Outline'], 'default' => 'solid'],
        ]];
        $limit = ['number', 'How many to show (0 = all)', 'default' => 0];

        return [
            'hero' => ['name' => 'Painted wall', 'group' => 'Openings', 'desc' => 'Big opening with the row of programme drawings', 'fields' => [
                'title' => ['textarea', 'Headline', 'default' => 'Your headline'], 'tagline' => ['text', 'Second line, for example in Hindi'], 'text' => $intro, 'buttons' => $buttons,
                'image'  => ['image', 'Photo (optional)'],
                'frieze' => ['toggle', 'Show the row of programme drawings', 'default' => true],
            ]],
            'title' => ['name' => 'Page title', 'group' => 'Openings', 'desc' => 'Title band for inner pages', 'fields' => [
                'title' => ['text', 'Title', 'default' => 'Page title'], 'text' => $intro, 'motif' => ['motif', 'Wall drawing'],
            ]],
            'text' => ['name' => 'Text', 'group' => 'Words and pictures', 'desc' => 'Heading with paragraphs', 'fields' => [
                'heading' => $heading, 'body' => ['rich', 'Text', 'default' => '<p>Write here.</p>'], 'buttons' => $buttons, 'colour' => $colour,
            ]],
            'media' => ['name' => 'Text beside a picture', 'group' => 'Words and pictures', 'desc' => 'Photo or drawing with text', 'fields' => [
                'heading' => $heading + ['default' => 'Heading'], 'body' => ['rich', 'Text', 'default' => '<p>Write here.</p>'], 'buttons' => $buttons,
                'image' => ['image', 'Photo'], 'motif' => ['motif', 'Drawing, used when there is no photo', 'default' => 'books'],
                'side' => ['select', 'Picture on the', 'options' => ['right' => 'Right', 'left' => 'Left'], 'default' => 'right'], 'colour' => $colour,
            ]],
            'columns' => ['name' => 'Columns', 'group' => 'Words and pictures', 'desc' => 'Two to four short texts side by side', 'fields' => [
                'heading' => $heading, 'items' => ['list', 'Columns', 'default' => [['title' => 'First', 'text' => 'Write here.'], ['title' => 'Second', 'text' => 'Write here.']], 'fields' => [
                    'title' => ['text', 'Title'], 'text' => ['textarea', 'Text'], 'motif' => ['motif', 'Drawing (optional)'],
                ]], 'colour' => $colour,
            ]],
            'image' => ['name' => 'Photo', 'group' => 'Words and pictures', 'desc' => 'One large photo with a caption', 'fields' => [
                'image' => ['image', 'Photo'], 'caption' => ['text', 'Caption'], 'wide' => ['toggle', 'Stretch to the full width'],
            ]],
            'photos' => ['name' => 'Photo grid', 'group' => 'Words and pictures', 'desc' => 'Several photos together', 'fields' => [
                'heading' => $heading, 'items' => ['list', 'Photos', 'fields' => ['image' => ['image', 'Photo'], 'caption' => ['text', 'Caption']]],
            ]],
            'video' => ['name' => 'YouTube video', 'group' => 'Words and pictures', 'desc' => 'Paste a YouTube link', 'fields' => [
                'heading' => $heading, 'url' => ['text', 'YouTube link'],
            ]],
            'slogan' => ['name' => 'Wall slogan', 'group' => 'Words and pictures', 'desc' => 'One strong sentence, painted large', 'fields' => [
                'text' => ['textarea', 'Slogan', 'default' => 'One strong sentence.'], 'source' => ['text', 'Where it comes from'], 'colour' => ['default' => 'dado'] + $colour,
            ]],
            'facts' => ['name' => 'Fact list', 'group' => 'Words and pictures', 'desc' => 'Labels with their details', 'fields' => [
                'heading' => $heading, 'items' => ['list', 'Facts', 'default' => [['label' => 'Label', 'text' => 'Detail']], 'fields' => ['label' => ['text', 'Label'], 'text' => ['textarea', 'Detail']]], 'colour' => $colour,
            ]],
            'questions' => ['name' => 'Questions and answers', 'group' => 'Words and pictures', 'desc' => 'Answers open when tapped', 'fields' => [
                'heading' => $heading, 'items' => ['list', 'Questions', 'default' => [['question' => 'A question?', 'answer' => 'The answer.']], 'fields' => ['question' => ['text', 'Question'], 'answer' => ['textarea', 'Answer']]], 'colour' => $colour,
            ]],
            'action' => ['name' => 'Call to action', 'group' => 'Words and pictures', 'desc' => 'Short message with buttons', 'fields' => [
                'heading' => $heading + ['default' => 'Heading'], 'text' => $intro, 'buttons' => $buttons, 'colour' => ['default' => 'stripe'] + $colour,
            ]],
            'programmes' => ['name' => 'Programmes', 'group' => 'From your records', 'desc' => 'Your programmes, by group', 'fields' => [
                'heading' => $heading, 'text' => $intro,
                'group'   => ['select', 'Show', 'options' => ['' => 'All groups'] + config(ContentTypes::class)->groups, 'default' => ''],
            ]],
            'figures' => ['name' => 'Year in figures', 'group' => 'From your records', 'desc' => 'Figures from the newest annual report', 'fields' => [
                'heading' => $heading, 'text' => $intro, 'limit' => ['default' => 6] + $limit, 'buttons' => $buttons,
            ]],
            'compare' => ['name' => 'Year by year', 'group' => 'From your records', 'desc' => 'Table comparing all annual reports', 'fields' => ['heading' => $heading, 'text' => $intro]],
            'reports' => ['name' => 'Annual reports', 'group' => 'From your records', 'desc' => 'List of reports to read or download', 'fields' => ['heading' => $heading, 'text' => $intro]],
            'trustees' => ['name' => 'Trustees', 'group' => 'From your records', 'desc' => 'Names, positions and photos', 'fields' => ['heading' => $heading, 'text' => $intro]],
            'news' => ['name' => 'News and events', 'group' => 'From your records', 'desc' => 'Newest items first', 'fields' => ['heading' => $heading, 'limit' => $limit]],
            'albums' => ['name' => 'Photo albums', 'group' => 'From your records', 'desc' => 'Albums from the gallery', 'fields' => ['heading' => $heading, 'limit' => $limit]],
            'form' => ['name' => 'Form', 'group' => 'Contact and giving', 'desc' => 'Contact, volunteer or donation enquiry', 'fields' => [
                'heading' => $heading + ['default' => 'Write to us'], 'text' => $intro,
                'kind'    => ['select', 'Kind of form', 'options' => ['contact' => 'Contact', 'volunteer' => 'Volunteer', 'donation' => 'Donation enquiry'], 'default' => 'contact'],
            ]],
            'contact' => ['name' => 'Contact details', 'group' => 'Contact and giving', 'desc' => 'Address, email and map from Settings', 'fields' => ['heading' => $heading, 'map' => ['toggle', 'Show the map', 'default' => true]]],
            'bank' => ['name' => 'Ways to give', 'group' => 'Contact and giving', 'desc' => 'Bank and UPI details from Settings', 'fields' => ['heading' => $heading, 'text' => $intro]],
            'registrations' => ['name' => 'Registrations', 'group' => 'Contact and giving', 'desc' => 'Registration numbers from Settings', 'fields' => ['heading' => $heading, 'text' => $intro]],
        ];
    }

    /** Keeps only known sections and fields, and cleans rich text. Run on everything the browser sends. */
    public static function clean(mixed $blocks): array
    {
        $defs = self::definitions();
        $out  = [];

        foreach (array_slice(is_array($blocks) ? $blocks : [], 0, 100) as $block) {
            $type = is_array($block) && is_string($block['type'] ?? null) ? $block['type'] : '';

            if (! isset($defs[$type])) {
                continue;
            }
            $id    = is_string($block['id'] ?? null) && preg_match('/^[a-z0-9]{4,20}$/', $block['id']) ? $block['id'] : bin2hex(random_bytes(5));
            $out[] = ['id' => $id, 'type' => $type, 'hidden' => ! empty($block['hidden']), 'data' => self::cleanFields($defs[$type]['fields'], is_array($block['data'] ?? null) ? $block['data'] : [])];
        }

        return $out;
    }

    public static function cleanFields(array $fields, array $data): array
    {
        $out = [];

        foreach ($fields as $key => $f) {
            $value = $data[$key] ?? null;

            if ($f[0] === 'list') {
                $rows      = is_array($value) ? array_slice(array_values($value), 0, 200) : [];
                $out[$key] = array_map(static fn ($row) => self::cleanFields($f['fields'], is_array($row) ? $row : []), $rows);

                continue;
            }
            $text      = is_scalar($value) ? trim((string) $value) : '';
            $out[$key] = match ($f[0]) {
                'rich'   => HtmlCleaner::clean(mb_substr($text, 0, 100000)),
                'toggle' => (bool) $value && $value !== 'false',
                'number' => max(0, min(100, (int) $text)),
                'select' => array_key_exists($text, config(ContentTypes::class)->options($f)) ? $text : (string) ($f['default'] ?? array_key_first(config(ContentTypes::class)->options($f))),
                'motif'  => isset(Motifs::NAMES[$text]) ? $text : '',
                'image', 'file' => media_url($text) ? $text : '',
                default => mb_substr($text, 0, 5000),
            };
        }

        return $out;
    }

    /** @return list<array{id:string,html:string}> */
    public static function render(array $blocks, bool $editing = false): array
    {
        $defs = self::definitions();
        $out  = [];

        foreach ($blocks as $block) {
            if (! isset($defs[$block['type'] ?? '']) || (! $editing && ! empty($block['hidden']))) {
                continue;
            }
            // Fields added to a section after a page was saved get their empty value here.
            $data = array_merge(self::cleanFields($defs[$block['type']]['fields'], []), $block['data'] ?? []);
            $ed   = $editing ? static fn (string $path): string => ' data-edit="' . esc($path, 'attr') . '"' : static fn (string $path): string => '';

            $out[] = ['id' => $block['id'], 'html' => view('site/blocks/' . $block['type'], $data + ['ed' => $ed, 'editing' => $editing, 'entries' => model(EntryModel::class)], ['saveData' => false, 'debug' => false])];
        }

        return $out;
    }
}
