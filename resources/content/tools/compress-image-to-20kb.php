<?php

/*
| Page text (heading, introduction, summary, card text, features, sections and FAQs) lives in
| resources/content/tool-content/compress-image-to-20kb.php and can be edited in the admin.
*/

return [
    'path' => 'tools/compress-image-to-20kb',
    'widget' => 'compressor',
    'category' => 'size',
    'name' => 'Compress Image to 20KB',
    'icon' => 'target',
    'title' => 'Compress Image to 20KB Online – Signatures & Photos, Free',
    'description' => 'Compress a signature, photo or ID image to 20KB or less online for free. The tool lowers quality first, then size, and shows the exact result. No sign-up.',
    'updated_at' => '2026-11-30',
    'figure' => 'signature-under-20kb',
    'widget_options' => ['output' => 'image/jpeg', 'target_kb' => 20],
    'related_tools' => ['compress-image-to-50kb', 'compress-image-to-100kb', 'compress-jpeg'],
];
