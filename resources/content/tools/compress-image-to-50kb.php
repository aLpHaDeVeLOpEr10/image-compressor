<?php

/*
| Page text (heading, introduction, summary, card text, features, sections and FAQs) lives in
| resources/content/tool-content/compress-image-to-50kb.php and can be edited in the admin.
*/

return [
    'path' => 'tools/compress-image-to-50kb',
    'widget' => 'compressor',
    'category' => 'size',
    'name' => 'Compress Image to 50KB',
    'icon' => 'target',
    'title' => 'Compress Image to 50KB Online – Reduce Photo Size Free',
    'description' => 'Compress a photo or image to 50KB online for free, for exam forms, avatars and small uploads. Set the target, compare the result and download a JPG.',
    'updated_at' => '2026-11-30',
    'figure' => 'target-50kb',
    'widget_options' => ['output' => 'image/jpeg', 'target_kb' => 50],
    'related_tools' => ['compress-image-to-20kb', 'compress-image-to-100kb', 'compress-jpeg'],
];
