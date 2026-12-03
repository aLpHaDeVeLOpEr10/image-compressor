<?php

/*
| Page text (heading, introduction, summary, card text, features, sections and FAQs) lives in
| resources/content/tool-content/resize-image.php and can be edited in the admin.
*/

return [
    'path' => 'tools/resize-image',
    'widget' => 'compressor',
    'category' => 'edit',
    'name' => 'Image Resizer',
    'icon' => 'minimize',
    'title' => 'Resize Image Online – Make Photos Smaller in Pixels, Free',
    'description' => 'Resize a JPG, PNG or WebP image online for free. Pick 75%, 50% or 25% or enter a width, keep the proportions and download a smaller, sharper file.',
    'updated_at' => '2026-12-03',
    'figure' => 'responsive-widths-sizes',
    'widget_options' => ['output' => 'original', 'quality' => 90, 'frame' => ['lock' => true, 'default' => 1, 'presets' => [['label' => '75%', 'percent' => 75], ['label' => '50%', 'percent' => 50], ['label' => '33%', 'percent' => 33], ['label' => '25%', 'percent' => 25]]]],
    'related_tools' => ['resize-image-to-pixels', 'passport-photo-size-reducer', 'mb-to-kb'],
];
