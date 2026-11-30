<?php

/*
| Page text (heading, introduction, summary, card text, features, sections and FAQs) lives in
| resources/content/tool-content/compress-png.php and can be edited in the admin.
*/

return [
    'path' => 'tools/compress-png',
    'widget' => 'compressor',
    'category' => 'compress',
    'name' => 'PNG Compressor',
    'icon' => 'layers',
    'title' => 'Compress PNG Online – Reduce PNG Size, Keep Transparency',
    'description' => 'Compress PNG images online for free and keep transparency. Reduce colours to a smaller palette, compare before and after, and download a lighter PNG.',
    'updated_at' => '2026-11-30',
    'figure' => 'png-palette-ladder',
    'widget_options' => ['input' => 'image/png'],
    'related_tools' => ['compress-jpeg', 'png-to-webp', 'png-to-jpg', 'compress-webp'],
];
