<?php

/*
| Page text (heading, introduction, summary, card text, features, sections and FAQs) lives in
| resources/content/tool-content/jpg-to-png.php and can be edited in the admin.
*/

return [
    'path' => 'tools/jpg-to-png',
    'widget' => 'compressor',
    'category' => 'convert',
    'name' => 'JPG to PNG Converter',
    'icon' => 'refresh',
    'title' => 'JPG to PNG Converter – Convert JPG to PNG Online Free',
    'description' => 'Convert JPG or JPEG images to PNG online for free. Save a lossless PNG for editing, or a smaller palette PNG for screenshots and logos. Runs in your browser.',
    'updated_at' => '2026-12-03',
    'figure' => 'format-size-comparison',
    'widget_options' => ['input' => ['image/jpeg'], 'outputs' => ['image/png'], 'output' => 'image/png', 'quality' => 100],
    'related_tools' => ['png-to-jpg', 'compress-png', 'avif-to-jpg'],
];
