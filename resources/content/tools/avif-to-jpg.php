<?php

/*
| Page text (heading, introduction, summary, card text, features, sections and FAQs) lives in
| resources/content/tool-content/avif-to-jpg.php and can be edited in the admin.
*/

return [
    'path' => 'tools/avif-to-jpg',
    'widget' => 'compressor',
    'category' => 'convert',
    'name' => 'AVIF to JPG Converter',
    'icon' => 'refresh',
    'title' => 'AVIF to JPG Converter – Convert AVIF Images to JPG Free',
    'description' => 'Convert AVIF images to JPG online for free, for apps, forms and editors that do not open AVIF yet. Runs in your browser; set quality or a target size.',
    'updated_at' => '2026-12-03',
    'figure' => 'jpg-webp-avif-equal-size',
    'widget_options' => ['input' => ['image/avif'], 'outputs' => ['image/jpeg'], 'output' => 'image/jpeg', 'quality' => 90],
    'related_tools' => ['webp-to-jpg', 'compress-jpeg', 'jpg-to-png'],
];
