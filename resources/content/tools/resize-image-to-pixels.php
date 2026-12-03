<?php

/*
| Page text (heading, introduction, summary, card text, features, sections and FAQs) lives in
| resources/content/tool-content/resize-image-to-pixels.php and can be edited in the admin.
*/

return [
    'path' => 'tools/resize-image-to-pixels',
    'widget' => 'compressor',
    'category' => 'edit',
    'name' => 'Resize Image to Pixels',
    'icon' => 'sliders',
    'title' => 'Resize Image to Exact Pixels – 1920×1080, 1080×1080 & More',
    'description' => 'Resize an image to exact pixel dimensions such as 1920 × 1080, 1080 × 1080 or 600 × 600. Choose what stays in the frame, never stretched. Free, in your browser.',
    'updated_at' => '2026-12-03',
    'figure' => 'resize-vs-quality',
    'widget_options' => ['output' => 'original', 'quality' => 90, 'frame' => ['lock' => true, 'presets' => [['label' => '1920 × 1080', 'width' => 1920, 'height' => 1080], ['label' => '1280 × 720', 'width' => 1280, 'height' => 720], ['label' => '1080 × 1080', 'width' => 1080, 'height' => 1080], ['label' => '800 × 600', 'width' => 800, 'height' => 600], ['label' => '600 × 600', 'width' => 600, 'height' => 600], ['label' => '300 × 300', 'width' => 300, 'height' => 300]]]],
    'related_tools' => ['resize-image', 'passport-photo-size-reducer', 'compress-image-to-100kb'],
];
