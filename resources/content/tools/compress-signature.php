<?php

/*
| Page text (heading, introduction, summary, card text, features, sections and FAQs) lives in
| resources/content/tool-content/compress-signature.php and can be edited in the admin.
*/

return [
    'path' => 'tools/compress-signature',
    'widget' => 'compressor',
    'category' => 'forms',
    'name' => 'Signature Compressor',
    'icon' => 'pencil',
    'title' => 'Signature Compressor – Resize a Signature to 10KB or 20KB',
    'description' => 'Compress a scanned or photographed signature to 10KB, 20KB or 50KB for online application forms. Keeps strokes sharp, runs in your browser, free.',
    'updated_at' => '2026-12-03',
    'figure' => 'signature-under-20kb',
    'widget_options' => ['output' => 'image/jpeg', 'target_kb' => 20],
    'related_tools' => ['compress-photo-for-online-form', 'compress-image-to-20kb', 'compress-image-to-50kb'],
];
