<?php

/*
| Page text (heading, introduction, summary, card text, features, sections and FAQs) lives in
| resources/content/tool-content/compress-image-to-100kb.php and can be edited in the admin.
*/

return [
    'path' => 'tools/compress-image-to-100kb',
    'widget' => 'compressor',
    'category' => 'size',
    'name' => 'Compress Image to 100KB',
    'icon' => 'target',
    'title' => 'Compress Image to 100KB Online – Free Photo Size Reducer',
    'description' => 'Compress a photo, ID picture or document scan to 100KB online for free. Pick JPG, compare before and after, and download a file that fits the upload limit.',
    'updated_at' => '2026-11-30',
    'figure' => 'scan-document-100kb',
    'widget_options' => ['output' => 'image/jpeg', 'target_kb' => 100],
    'related_tools' => ['compress-image-to-50kb', 'compress-image-to-200kb', 'compress-jpeg'],
];
