<?php

/*
| Page text (heading, introduction, summary, card text, features, sections and FAQs) lives in
| resources/content/tool-content/passport-photo-size-reducer.php and can be edited in the admin.
*/

return [
    'path' => 'tools/passport-photo-size-reducer',
    'widget' => 'compressor',
    'category' => 'edit',
    'name' => 'Passport Photo Size Reducer',
    'icon' => 'image',
    'title' => 'Passport Photo Size Reducer – Crop & Resize for Online Forms',
    'description' => 'Crop a photo to a passport shape such as 35 × 45 mm or 2 × 2 in, set the pixel size and reduce the file to the KB limit for online applications. Free.',
    'updated_at' => '2026-12-03',
    'figure' => 'resize-vs-quality',
    'widget_options' => ['output' => 'image/jpeg', 'quality' => 90, 'frame' => ['lock' => false, 'default' => 0, 'presets' => [['label' => '35 × 45 mm · 700 × 900', 'width' => 700, 'height' => 900], ['label' => '600 × 750 px', 'width' => 600, 'height' => 750], ['label' => '2 × 2 in · 600 × 600', 'width' => 600, 'height' => 600], ['label' => '2 × 2 in · 1200 × 1200', 'width' => 1200, 'height' => 1200]]]],
    'related_tools' => ['compress-photo-for-online-form', 'compress-signature', 'resize-image-to-pixels'],
];
