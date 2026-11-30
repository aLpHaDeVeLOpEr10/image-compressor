<?php

/*
| Page text (heading, introduction, summary, card text, features, sections and FAQs) lives in
| resources/content/tool-content/compress-image-to-200kb.php and can be edited in the admin.
*/

return [
    'path' => 'tools/compress-image-to-200kb',
    'widget' => 'compressor',
    'category' => 'size',
    'name' => 'Compress Image to 200KB',
    'icon' => 'target',
    'title' => 'Compress Image to 200KB Online – Reduce JPG Size Free',
    'description' => 'Compress an image to 200KB online for free, for document uploads, listings and web pages. Keep good quality, compare the result and download a JPG.',
    'updated_at' => '2026-11-30',
    'figure' => 'target-200kb',
    'widget_options' => ['output' => 'image/jpeg', 'target_kb' => 200],
    'related_tools' => ['compress-image-to-100kb', 'compress-image-to-500kb', 'jpg-to-webp'],
];
