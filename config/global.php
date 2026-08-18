<?php

$imageConfig = [
    'cause' => [
        'min_width' => 1200,
        'ratio' => 1.333,
        'thumbnail_required' => true,
        'thumbnail_divider' => 3,
    ],
    'blog' => [
        'min_width' => 1120,
        'ratio' => 1.33,
        'thumbnail_required' => true,
        'thumbnail_divider' => 2,
    ],
    'news' => [
        'min_width' => 1920, // w: 1060
        'ratio' => 1.81,
        'thumbnail_required' => true,
        'thumbnail_divider' => 4,
    ],
    'impacts' => [
        'min_width' => 1200, // w: 1060
        'ratio' => 1.33,
        'thumbnail_required' => true,
        'thumbnail_divider' => 3,
    ],
    'entity_logo' => [
        'min_width' => 300,
        'ratio' => 1,
        'thumbnail_required' => false,
        'thumbnail_divider' => 1
    ],
    'event' => [
        'min_width' => 1200,
        'ratio' => 1.5,
        'thumbnail_required' => true,
        'thumbnail_divider' => 3
    ],
    'book' => [
        'min_width' => 1200,
        'ratio' => 1.5,
        'thumbnail_required' => false,
        'thumbnail_divider' => 3
    ],
    'program' => [
        'min_width' => 600,
        'ratio' => 1.5,
        'thumbnail_required' => false,
        'thumbnail_divider' => 3
    ],
    'gallery' => [
        'min_width' => 1000,
        'ratio' => 1,
        'thumbnail_required' => true,
        'thumbnail_divider' => 3
    ]
];

return [
    'image_config' => $imageConfig,
];
