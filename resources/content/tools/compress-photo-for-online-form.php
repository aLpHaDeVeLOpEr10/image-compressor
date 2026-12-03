<?php

/*
| Page text (heading, introduction, summary, card text, features, sections and FAQs) lives in
| resources/content/tool-content/compress-photo-for-online-form.php and can be edited in the admin.
*/

return [
    'path' => 'tools/compress-photo-for-online-form',
    'widget' => 'compressor',
    'category' => 'forms',
    'name' => 'Photo Size Reducer for Online Forms',
    'icon' => 'file',
    'title' => 'Photo Size Reducer for Online Forms – Under 50KB or 100KB',
    'description' => 'Reduce a photo for an online application, exam or job form to the KB limit it asks for. Check the dimensions, compare the result and download a JPG.',
    'updated_at' => '2026-12-03',
    'figure' => 'resize-vs-quality',
    'widget_options' => ['output' => 'image/jpeg', 'target_kb' => 50],
    'related_tools' => ['compress-signature', 'compress-image-to-50kb', 'compress-image-to-100kb'],
];
