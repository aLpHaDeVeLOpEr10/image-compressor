<?php

/*
| Page text (heading, introduction, summary, card text, features, sections and FAQs) lives in
| resources/content/tool-content/compress-image-to-1mb.php and can be edited in the admin.
*/

return [
    'path' => 'tools/compress-image-to-1mb',
    'widget' => 'compressor',
    'category' => 'size',
    'name' => 'Compress Image to 1MB',
    'icon' => 'target',
    'title' => 'Compress Image to 1MB Online – Shrink Large Photos Free',
    'description' => 'Compress a large photo to under 1MB online for free, often at full resolution. Ideal for email, listings and uploads with a 1MB limit. No sign-up.',
    'updated_at' => '2026-11-30',
    'figure' => 'target-1mb',
    'widget_options' => ['output' => 'image/jpeg', 'target_kb' => 1024],
    'related_tools' => ['compress-image-to-500kb', 'compress-jpeg', 'jpg-to-webp'],
];
