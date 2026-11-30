<?php

/*
| Page text (heading, introduction, summary, card text, features, sections and FAQs) lives in
| resources/content/tool-content/compress-image-to-500kb.php and can be edited in the admin.
*/

return [
    'path' => 'tools/compress-image-to-500kb',
    'widget' => 'compressor',
    'category' => 'size',
    'name' => 'Compress Image to 500KB',
    'icon' => 'target',
    'title' => 'Compress Image to 500KB Online – Keep Photos Sharp',
    'description' => 'Compress a large photo to 500KB online for free and keep sharp detail. Ideal for portfolios, websites and forms with a 500KB limit. No sign-up.',
    'updated_at' => '2026-11-30',
    'figure' => 'target-500kb',
    'widget_options' => ['output' => 'image/jpeg', 'target_kb' => 500],
    'related_tools' => ['compress-image-to-200kb', 'compress-image-to-1mb', 'jpg-to-webp'],
];
