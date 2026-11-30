<?php

/*
| Default content for the PNG Compressor tool. Every key can be edited in the admin; saved values win.
| Numbered keys (feature_1, how_to_step_1_title, benefit_1_title, faq_1_question, ...) form lists: add the next number
| to add an item, or clear the first part of an item to hide it.
*/

return [
    // Hero.
    'h1' => 'Compress PNG Images Online',
    'intro' => ['type' => 'textarea', 'value' => 'Make screenshots, logos and graphics smaller while keeping them as PNG with transparent backgrounds intact. Choose how many colours to keep, compare and download.'],

    // Summary box and its example figure (also the page's social share image unless one is uploaded).
    'summary' => ['type' => 'textarea', 'value' => 'Upload a PNG and lower the quality below 100%: the image is reduced to a palette of up to 256 colours, which often cuts screenshots and graphics by 70% or more while keeping transparency. Keep 100% for a lossless re-save. For photos saved as PNG, converting to JPG or WebP saves far more.'],
    'figure_alt' => ['type' => 'textarea', 'value' => 'Crops of the same PNG screenshot saved lossless and reduced to 256, 64 and 16 colours, showing banding in the gradient chart at 16 colours'],
    'figure_caption' => ['type' => 'textarea', 'value' => 'PNG sizes: lossless 175 KB, 256 colours 43.3 KB, 64 colours 32.6 KB, 16 colours 23.1 KB. The 256-colour version is a quarter of the size and looks the same; banding only appears in the gradient at 16 colours. Produced with the server fallback\'s palette conversion; the in-browser encoder uses a different quantizer, so its results differ slightly.'],

    // Tool card text used in "All tools" grids.
    'card_description' => ['type' => 'textarea', 'value' => 'Shrink PNG screenshots, logos and graphics and keep transparency.'],

    // Structured data feature list.
    'feature_1' => 'Compresses PNG images up to {max_upload_mb} MB',
    'feature_2' => 'Palette reduction from 256 down to 16 colours',
    'feature_3' => 'Keeps full and partial transparency',
    'feature_4' => 'Lossless re-save at 100% quality',
    'feature_5' => 'Runs in your browser, with an in-memory server fallback for older browsers',

    // Introduction section.
    'why_heading' => 'How PNG compression works',
    'why_body' => ['type' => 'html', 'value' => <<<'HTML'
<p>PNG is lossless: it stores every pixel exactly, which keeps text and edges perfectly sharp but makes files large. A full-screen screenshot can easily be a few hundred kilobytes even though it contains only a handful of distinct colours.</p>
<p>The biggest saving comes from <strong>palette reduction</strong>. Instead of storing millions of possible colours per pixel, the image is mapped to a palette of at most 256 colours, and each pixel stores a single number. In our test screenshot that alone took the file from 175 KB to 43.3 KB with no visible change. Lower quality settings use fewer colours, which saves a little more but can cause banding in gradients.</p>
<p>Transparency is kept, including soft, semi-transparent edges, so logos and cut-outs still sit cleanly on any background.</p>
HTML],

    // How-to steps.
    'how_to_heading' => 'How to compress a PNG',
    'how_to_step_1_title' => 'Add your PNG',
    'how_to_step_1_text' => ['type' => 'textarea', 'value' => 'Drag and drop, choose a file or paste a screenshot straight from the clipboard.'],
    'how_to_step_2_title' => 'Choose the colours to keep',
    'how_to_step_2_text' => ['type' => 'textarea', 'value' => '90% and above keeps about 256 colours; lower settings keep fewer. 100% re-saves losslessly.'],
    'how_to_step_3_title' => 'Check gradients and download',
    'how_to_step_3_text' => ['type' => 'textarea', 'value' => 'Zoom in on gradients, shadows and small text, then download the smaller PNG.'],

    // Detailed guidance section.
    'details_heading' => 'PNG, JPG or WebP: which should you use?',
    'details_body' => ['type' => 'html', 'value' => <<<'HTML'
<table>
    <thead>
        <tr><th>Image</th><th>Best choice</th><th>Why</th></tr>
    </thead>
    <tbody>
        <tr><td>Screenshot, diagram, chart</td><td>Compressed PNG</td><td>Sharp text and flat colours survive palette reduction well.</td></tr>
        <tr><td>Logo or icon with transparency</td><td>Compressed PNG or WebP</td><td>Both keep transparency; WebP is usually smaller.</td></tr>
        <tr><td>Photo saved as PNG</td><td><a href="{url:tools.png-to-jpg}">Convert to JPG</a></td><td>Photos have too many colours for a palette; JPG is far smaller.</td></tr>
        <tr><td>Photo or cut-out that needs transparency</td><td><a href="{url:tools.png-to-webp}">Convert to WebP</a></td><td>Small like JPG, transparent like PNG.</td></tr>
    </tbody>
</table>
<p>In our side-by-side test, the same photo was 316 KB as lossless PNG, 109 KB as JPG and 78.9 KB as WebP. PNG is the right format for exact pixels and crisp text, not for photographs.</p>

<h3>Avoiding banding</h3>
<p>Smooth gradients, soft shadows and blurred backgrounds need many shades. If you see stripes appear in these areas, raise the quality so more colours are kept, or use WebP for that image.</p>

<h3>Where the compression runs</h3>
<p>Palette reduction runs in your browser. Older browsers without the required features fall back to our server, which processes the image in memory, keeps transparent PNGs lossless and does not store the file.</p>
HTML],

    // Benefits grid. Icons are names from resources/views/components/ui/icon.blade.php.
    'benefits_heading' => 'Why use this PNG compressor?',
    'benefit_1_icon' => 'layers',
    'benefit_1_title' => 'Transparency kept',
    'benefit_1_text' => ['type' => 'textarea', 'value' => 'Transparent and semi-transparent pixels survive compression, so logos stay clean.'],
    'benefit_2_icon' => 'minimize',
    'benefit_2_title' => 'Big savings on graphics',
    'benefit_2_text' => ['type' => 'textarea', 'value' => 'Screenshots and charts often shrink to a quarter of their size with no visible change.'],
    'benefit_3_icon' => 'sliders',
    'benefit_3_title' => 'Choose the trade-off',
    'benefit_3_text' => ['type' => 'textarea', 'value' => 'Pick fewer colours for a smaller file, or 100% to keep the PNG lossless.'],
    'benefit_4_icon' => 'lock',
    'benefit_4_title' => 'Private by default',
    'benefit_4_text' => ['type' => 'textarea', 'value' => 'Compression runs on your device in modern browsers; nothing is stored.'],

    // FAQs.
    'faq_1_question' => 'Does compressing a PNG keep the transparent background?',
    'faq_1_answer' => ['type' => 'html', 'value' => '<p>Yes. Both full and partial transparency are kept when the output stays PNG. Only converting to JPG fills transparent areas with white.</p>'],
    'faq_2_question' => 'Is PNG compression lossless?',
    'faq_2_answer' => ['type' => 'html', 'value' => '<p>At 100% quality, yes: the PNG is re-saved losslessly with maximum compression. Below 100%, colours are reduced to a palette, which is lossy, although with 256 colours the change is rarely visible in screenshots and graphics.</p>'],
    'faq_3_question' => 'Why is my compressed PNG still large?',
    'faq_3_answer' => ['type' => 'html', 'value' => '<p>It is probably a photo or contains smooth gradients, which need far more than 256 colours. For photos, <a href="{url:tools.png-to-jpg}">convert to JPG</a>, or <a href="{url:tools.png-to-webp}">to WebP</a> if you need transparency.</p>'],
    'faq_4_question' => 'What quality should I use for screenshots?',
    'faq_4_answer' => ['type' => 'html', 'value' => '<p>Start at 90% or above, which keeps about 256 colours. Text stays sharp because PNG never blurs edges; only the number of colours changes.</p>'],
    'faq_5_question' => 'Can I compress a PNG to a specific size?',
    'faq_5_answer' => ['type' => 'html', 'value' => '<p>Yes. Choose a target size and the tool tries fewer colours first, then smaller dimensions if needed. For hard limits on photos, JPG reaches small sizes far more easily; see <a href="{url:tools.compress-image-to-100kb}">compress to 100KB</a>.</p>'],
];
