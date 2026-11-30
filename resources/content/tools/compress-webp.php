<?php

/*
| Page text (heading, introduction, summary, card text, features, sections and FAQs) lives in
| resources/content/tool-content/compress-webp.php and can be edited in the admin.
*/

return [
    'path' => 'tools/compress-webp',
    'widget' => 'compressor',
    'category' => 'compress',
    'name' => 'WebP Compressor',
    'icon' => 'zap',
    'title' => 'Compress WebP Online – Reduce WebP File Size Free',
    'description' => 'Compress WebP images online for free. Lower the quality or set a target size, keep transparency, compare before and after, and download a smaller WebP.',
    'updated_at' => '2026-11-30',
    'figure' => 'jpg-vs-webp-equal-size',
    'widget_options' => ['input' => 'image/webp'],
    'related_tools' => ['compress-jpeg', 'compress-png', 'webp-to-jpg', 'jpg-to-webp'],
];
