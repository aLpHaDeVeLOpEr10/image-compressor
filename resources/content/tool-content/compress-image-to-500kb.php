<?php

/*
| Default content for the Compress Image to 500KB tool. Every key can be edited in the admin; saved values win.
| Numbered keys (feature_1, how_to_step_1_title, benefit_1_title, faq_1_question, ...) form lists: add the next number
| to add an item, or clear the first part of an item to hide it.
*/

return [
    // Hero.
    'h1' => 'Compress Image to 500KB',
    'intro' => ['type' => 'textarea', 'value' => 'Shrink a large photo to 500KB and keep it sharp at full resolution. Good for portfolios, websites, listings and forms with a 500KB limit. The target and JPG output are preselected.'],

    // Summary box and its example figure (also the page's social share image unless one is uploaded).
    'summary' => ['type' => 'textarea', 'value' => 'Upload your photo and select Compress Image; 500 KB is already selected. Most phone and camera photos fit at their original resolution with a medium-high quality, so the result looks close to the original. Raise the quality slider if you want the tool to try harder to keep detail.'],
    'figure_alt' => ['type' => 'textarea', 'value' => 'A 12-megapixel landscape test photo compressed with a 500 KB target, shown with its measured size, dimensions and quality'],
    'figure_caption' => ['type' => 'textarea', 'value' => 'A 4000 × 3000 photo (2.61 MB) compressed with a 500 KB target: 497 KB at the full 4000 × 3000 pixels, JPG quality 62, with no resizing. That is about a fifth of the original size. Measured with the PicsCompressor server compressor.'],

    // Tool card text used in "All tools" grids.
    'card_description' => ['type' => 'textarea', 'value' => 'Shrink large photos to 500KB at full resolution for portfolios and sites.'],

    // Structured data feature list.
    'feature_1' => 'Preset 500 KB target with JPG output',
    'feature_2' => 'Keeps full resolution whenever the target allows',
    'feature_3' => 'Shows the exact final size, dimensions and quality',
    'feature_4' => 'Works with JPG, PNG and WebP up to {max_upload_mb} MB',
    'feature_5' => 'Runs in your browser; the image is not uploaded',

    // Introduction section.
    'why_heading' => '500KB: small enough to share, big enough to look good',
    'why_body' => ['type' => 'html', 'value' => <<<'HTML'
<p>500 KB is a comfortable budget. In our test, a 12-megapixel photo fitted at its <strong>full 4000 × 3000 resolution</strong> with JPG quality 62, about a fifth of its original 2.61 MB. That is enough for viewing on large screens, zooming in and many prints.</p>
<p>Typical uses are portfolio and gallery sites, hero images, real-estate and car listings, competition entries and forms that allow up to 500 KB. For smaller limits, see <a href="{url:tools.compress-image-to-200kb}">compress to 200KB</a>; for email attachments, <a href="{url:tools.compress-image-to-1mb}">compress to 1MB</a>.</p>
HTML],

    // How-to steps.
    'how_to_heading' => 'How to compress an image to 500KB',
    'how_to_step_1_title' => 'Add your photo',
    'how_to_step_1_text' => ['type' => 'textarea', 'value' => 'Drop a JPG, PNG or WebP here, up to {max_upload_mb} MB.'],
    'how_to_step_2_title' => 'Compress to 500 KB',
    'how_to_step_2_text' => ['type' => 'textarea', 'value' => 'The target and JPG output are set. Raise the quality slider to 85–90% to favour detail.'],
    'how_to_step_3_title' => 'Compare and download',
    'how_to_step_3_text' => ['type' => 'textarea', 'value' => 'Use side-by-side view to check fine detail, then download.'],

    // Detailed guidance section.
    'details_heading' => 'Keeping detail at 500KB',
    'details_body' => ['type' => 'html', 'value' => <<<'HTML'
<h3>How the quality slider works with a target</h3>
<p>With a target size, the quality slider sets the highest quality the tool will use. It starts there and steps down only until the file fits. Setting it to 85–90% lets photos that compress easily keep more detail, while busy photos still drop to whatever quality fits 500 KB.</p>

<h3>Images that may not fit at full size</h3>
<ul>
    <li><strong>Very high-resolution files</strong>, such as 24–50 megapixel camera images, may need resizing to reach 500 KB.</li>
    <li><strong>Noisy low-light photos</strong> and dense textures like foliage, gravel or crowds use more bytes.</li>
    <li><strong>Large PNG screenshots</strong> are often smaller as compressed PNG or WebP than as JPG.</li>
</ul>

<h3>For your own website</h3>
<p>500 KB is generous for one image on a page. If page speed matters, resize hero images to the width they are displayed at and consider WebP; the <a href="{url:tools.compress-webp}">WebP compressor</a> and <a href="{url:tools.jpg-to-webp}">JPG to WebP converter</a> can get the same image well under 200 KB.</p>

<h3>Other sizes</h3>
<p>Need a different limit? Try <a href="{url:tools.compress-image-to-200kb}">compress to 200 KB</a> or <a href="{url:tools.compress-image-to-1mb}">compress to 1 MB</a>, or use the <a href="{url:home}">image compressor</a> to set any size from 5 KB to 20 MB.</p>
HTML],

    // Benefits grid. Icons are names from resources/views/components/ui/icon.blade.php.
    'benefits_heading' => 'Why use this 500KB compressor?',
    'benefit_1_icon' => 'image',
    'benefit_1_title' => 'Full resolution kept',
    'benefit_1_text' => ['type' => 'textarea', 'value' => 'Typical phone photos fit at their original pixel size.'],
    'benefit_2_icon' => 'sliders',
    'benefit_2_title' => 'You set the ceiling',
    'benefit_2_text' => ['type' => 'textarea', 'value' => 'Choose the highest quality to try; the tool steps down only as far as needed.'],
    'benefit_3_icon' => 'columns',
    'benefit_3_title' => 'Side-by-side check',
    'benefit_3_text' => ['type' => 'textarea', 'value' => 'Compare original and result in a slider or next to each other.'],
    'benefit_4_icon' => 'lock',
    'benefit_4_title' => 'On your device',
    'benefit_4_text' => ['type' => 'textarea', 'value' => 'JPG compression happens in your browser; nothing is uploaded.'],

    // FAQs.
    'faq_1_question' => 'How do I compress a photo to 500KB?',
    'faq_1_answer' => ['type' => 'html', 'value' => '<p>Upload it here and select <strong>Compress Image</strong>. The 500 KB target and JPG output are preselected. The result shows the final size, dimensions and quality.</p>'],
    'faq_2_question' => 'Will a 500KB photo look worse than the original?',
    'faq_2_answer' => ['type' => 'html', 'value' => '<p>Rarely at normal viewing size. A typical 12-megapixel photo fits at full resolution around quality 60–70, which looks very close to the original. Zoom in to 100% to see the difference.</p>'],
    'faq_3_question' => 'Is 500KB good enough to print?',
    'faq_3_answer' => ['type' => 'html', 'value' => '<p>For everyday print sizes, often yes, because the resolution is kept. For large prints or professional printing, send the original file instead.</p>'],
    'faq_4_question' => 'Can I compress a 10MB photo to 500KB?',
    'faq_4_answer' => ['type' => 'html', 'value' => '<p>Yes, files up to {max_upload_mb} MB are accepted. Very high-resolution images may be resized slightly to reach the target; the result tells you if that happened.</p>'],
    'faq_5_question' => 'Should I use JPG or WebP at 500KB?',
    'faq_5_answer' => ['type' => 'html', 'value' => '<p>JPG for forms, email and printing; WebP for your own website, where it usually looks better at the same size. Change the output format above the Compress button.</p>'],
];
