<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

/**
 * Content edited in the admin outside the page builder. Add a field here and it
 * appears in the admin form; read it in the matching view.
 *
 * Field: [type, label, options]. Types: text, textarea, rich, image, file, select, motif, list, programme.
 */
class ContentTypes extends BaseConfig
{
    public array $groups = [
        'education' => 'Education and livelihood',
        'health'    => 'Health and care',
        'awareness' => 'Rights and awareness',
        'culture'   => 'Culture',
    ];

    public array $types = [
        'programme' => [
            'one' => 'Programme', 'many' => 'Programmes', 'path' => 'programmes', 'dated' => false, 'titleLabel' => 'Programme name',
            'fields' => [
                'group'   => ['select', 'Group', 'options' => 'groups'],
                'motif'   => ['motif', 'Wall drawing', 'help' => 'The drawing used for this programme when it has no photo.'],
                'summary' => ['textarea', 'One-line summary'],
                'image'   => ['image', 'Photo', 'help' => 'Optional. Shown at the top of the programme page.'],
                'body'    => ['rich', 'Full description'],
            ],
        ],
        'report' => [
            'one' => 'Annual report', 'many' => 'Annual reports', 'path' => 'reports', 'dated' => true, 'titleLabel' => 'Financial year', 'dateLabel' => 'Year ended on',
            'fields' => [
                'summary' => ['textarea', 'Summary'],
                'file'    => ['file', 'Report file (PDF)'],
                'figures' => ['list', 'Figures for the year', 'help' => 'Use exactly the same wording each year, so the years line up in the comparison table.', 'fields' => [
                    'number'    => ['text', 'Figure'],
                    'label'     => ['text', 'What it counts'],
                    'programme' => ['programme', 'Programme'],
                ]],
                'body' => ['rich', 'More about the year'],
            ],
        ],
        'trustee' => [
            'one' => 'Trustee', 'many' => 'Trustees', 'path' => null, 'dated' => false, 'titleLabel' => 'Name',
            'fields' => [
                'role'  => ['text', 'Position'],
                'image' => ['image', 'Photo'],
                'bio'   => ['textarea', 'Short introduction'],
            ],
        ],
        'post' => [
            'one' => 'News item', 'many' => 'News and events', 'path' => 'news', 'dated' => true, 'titleLabel' => 'Headline', 'dateLabel' => 'Date',
            'fields' => [
                'kind'    => ['select', 'Kind', 'options' => ['news' => 'News', 'event' => 'Event']],
                'place'   => ['text', 'Place (for events)'],
                'summary' => ['textarea', 'Summary'],
                'image'   => ['image', 'Photo'],
                'body'    => ['rich', 'Full story'],
            ],
        ],
        'album' => [
            'one' => 'Photo album', 'many' => 'Photo gallery', 'path' => 'gallery', 'dated' => true, 'titleLabel' => 'Album name', 'dateLabel' => 'Date',
            'fields' => [
                'summary' => ['textarea', 'Description'],
                'photos'  => ['list', 'Photos', 'fields' => [
                    'image'   => ['image', 'Photo'],
                    'caption' => ['text', 'Caption'],
                ]],
            ],
        ],
    ];

    public function options(array $field): array
    {
        return ($field['options'] ?? null) === 'groups' ? $this->groups : (array) ($field['options'] ?? []);
    }
}
