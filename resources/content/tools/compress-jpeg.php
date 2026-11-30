<?php

/*
| Page text (heading, introduction, summary, card text, features, sections and FAQs) lives in
| resources/content/tool-content/compress-jpeg.php and can be edited in the admin.
*/

return [
    'path' => 'tools/compress-jpeg',
    'widget' => 'compressor',
    'category' => 'compress',
    'name' => 'JPEG Compressor',
    'icon' => 'minimize',
    'title' => 'Compress JPEG Online – Reduce JPG File Size Free',
    'description' => 'Compress JPEG and JPG photos online for free. Pick a quality or a target size, compare before and after, and download a smaller JPG. Runs in your browser.',
    'updated_at' => '2026-11-30',
    'figure' => 'jpg-quality-ladder',
    'widget_options' => ['input' => 'image/jpeg'],
    'related_tools' => ['compress-png', 'compress-webp', 'jpg-to-webp', 'compress-image-to-100kb'],
];
