<?php

/*
| Page text (heading, introduction, summary, card text, features, sections and FAQs) lives in
| resources/content/tool-content/mb-to-kb.php and can be edited in the admin.
*/

return [
    'path' => 'tools/mb-to-kb',
    'widget' => 'compressor',
    'category' => 'size',
    'name' => 'Image MB to KB Converter',
    'icon' => 'sliders',
    'title' => 'Convert Image MB to KB – Reduce Photo Size Online, Free',
    'description' => 'Reduce an image from MB to KB online for free. See how many KB are in a MB, which pixel sizes fit 50KB to 500KB, and compress your photo to the size you need.',
    'updated_at' => '2026-12-03',
    'figure' => 'responsive-widths-sizes',
    'widget_options' => ['output' => 'image/jpeg', 'target_kb' => 100],
    'related_tools' => ['compress-image-to-100kb', 'compress-image-to-200kb', 'compress-image-to-500kb'],
];
