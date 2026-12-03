<?php

/*
| Default content for the Compress Image to 1MB tool. Every key can be edited in the admin; saved values win.
| Numbered keys (feature_1, how_to_step_1_title, benefit_1_title, faq_1_question, ...) form lists: add the next number
| to add an item, or clear the first part of an item to hide it.
*/

return [
    // Hero.
    'h1' => 'Compress Image to 1MB',
    'intro' => ['type' => 'textarea', 'value' => 'Bring a large photo under 1MB for email, messaging, listings and upload forms, usually without changing its resolution. The 1 MB target and JPG output are preselected.'],

    // Summary box and its example figure (also the page's social share image unless one is uploaded).
    'summary' => ['type' => 'textarea', 'value' => 'Upload your photo and select Compress Image; 1 MB is already selected. Typical phone photos fit at full resolution with a high quality, so the result is hard to tell apart from the original. Very large camera files or PNG screenshots may need a little more reduction, and the result tells you exactly what changed.'],
    'figure_alt' => ['type' => 'textarea', 'value' => 'A 12-megapixel landscape test photo compressed with a 1 MB target, shown with its measured size, dimensions and quality'],
    'figure_caption' => ['type' => 'textarea', 'value' => 'A 4000 × 3000 photo (2.61 MB) compressed with a 1 MB target: 1,000 KB at the full 4000 × 3000 pixels, JPG quality 83, with no resizing. Quality 83 is in the range most people cannot tell from the original. Measured with the PicsCompressor server compressor.'],

    // Tool card text used in "All tools" grids.
    'card_description' => ['type' => 'textarea', 'value' => 'Get large photos under 1MB for email and uploads, at full resolution.'],

    // Structured data feature list.
    'feature_1' => 'Preset 1 MB target with JPG output',
    'feature_2' => 'Keeps full resolution whenever the target allows',
    'feature_3' => 'Shows the exact final size, dimensions and quality',
    'feature_4' => 'Works with JPG, PNG and WebP up to {max_upload_mb} MB',
    'feature_5' => 'Runs in your browser; the image is not uploaded',

    // Introduction section.
    'why_heading' => 'Getting big photos under 1MB',
    'why_body' => ['type' => 'html', 'value' => <<<'HTML'
<p>Modern phones save photos at 2–6 MB, and HEIC photos converted to JPG can be larger still. Many places draw the line at 1 MB: upload forms, listing sites, support tickets, and email when you want to send several photos without hitting attachment limits.</p>
<p>The good news is that 1 MB is plenty for a high-quality photo. In our test, a 12-megapixel photo (2.61 MB) came out at 1,000 KB with its <strong>full 4000 × 3000 resolution</strong> and JPG quality 83. You keep the ability to zoom and crop later, with a file less than half the size.</p>
HTML],

    // How-to steps.
    'how_to_heading' => 'How to compress an image to 1MB',
    'how_to_step_1_title' => 'Add your photo',
    'how_to_step_1_text' => ['type' => 'textarea', 'value' => 'Drop a JPG, PNG or WebP here, or choose it from your gallery, up to {max_upload_mb} MB.'],
    'how_to_step_2_title' => 'Compress to 1 MB',
    'how_to_step_2_text' => ['type' => 'textarea', 'value' => 'The target and JPG output are set. Select Compress Image.'],
    'how_to_step_3_title' => 'Download and send',
    'how_to_step_3_text' => ['type' => 'textarea', 'value' => 'Check the size shown, download, and attach or upload the new file.'],

    // Detailed guidance section.
    'details_heading' => 'Tips for photos under 1MB',
    'details_body' => ['type' => 'html', 'value' => <<<'HTML'
<h3>Sending several photos by email</h3>
<p>Many email services limit a message to about 20–25 MB in total, and attachments grow by about a third when they are encoded for sending. Ten photos at 1 MB each fit comfortably; ten originals at 4 MB each often do not.</p>

<h3>Large PNG screenshots</h3>
<p>A full-screen PNG screenshot can be several megabytes. Converting it to JPG at this target works, but text may get soft edges. For screenshots, the <a href="{url:tools.compress-png}">PNG compressor</a> or <a href="{url:tools.png-to-webp}">PNG to WebP converter</a> often reaches the same size with sharper text.</p>

<h3>Camera files above 20 megapixels</h3>
<p>High-resolution camera JPGs carry far more detail. They may fit 1 MB only at a lower quality or after slight resizing. If you need to stay sharp, consider whether the recipient accepts 2 MB: choose <strong>Custom size</strong> and enter 2048.</p>

<h3>Rejected at 1,000 KB?</h3>
<p>This tool counts 1 MB as 1,024 KB (1,048,576 bytes). A site that counts 1 MB as 1,000,000 bytes may reject a file just under our limit. Enter a custom target of 950 KB to be safe.</p>

<h3>Other sizes</h3>
<p>Need a different limit? Try <a href="{url:tools.compress-image-to-500kb}">compress to 500 KB</a>, or use the <a href="{url:home}">image compressor</a> to set any size from 5 KB to 20 MB.</p>
HTML],

    // Benefits grid. Icons are names from resources/views/components/ui/icon.blade.php.
    'benefits_heading' => 'Why use this 1MB compressor?',
    'benefit_1_icon' => 'image',
    'benefit_1_title' => 'High quality kept',
    'benefit_1_text' => ['type' => 'textarea', 'value' => 'Typical photos fit at full resolution with a quality around 80 or higher.'],
    'benefit_2_icon' => 'mail',
    'benefit_2_title' => 'Email-friendly',
    'benefit_2_text' => ['type' => 'textarea', 'value' => 'Send more photos per message without hitting attachment limits.'],
    'benefit_3_icon' => 'eye-off',
    'benefit_3_title' => 'Location data removed',
    'benefit_3_text' => ['type' => 'textarea', 'value' => 'GPS and camera metadata are stripped before you share the photo.'],
    'benefit_4_icon' => 'lock',
    'benefit_4_title' => 'Private',
    'benefit_4_text' => ['type' => 'textarea', 'value' => 'Compression runs in your browser; photos are never uploaded or stored.'],

    // FAQs.
    'faq_1_question' => 'How do I reduce a photo to under 1MB?',
    'faq_1_answer' => ['type' => 'html', 'value' => '<p>Upload the photo here and select <strong>Compress Image</strong>. The 1 MB target and JPG output are already selected, and the result shows the exact size before you download.</p>'],
    'faq_2_question' => 'Will my photo lose quality at 1MB?',
    'faq_2_answer' => ['type' => 'html', 'value' => '<p>Very little for typical phone photos. In our test a 12-megapixel photo fitted at quality 83 with no resizing, which is hard to tell apart from the original at normal viewing size.</p>'],
    'faq_3_question' => 'Can I compress an iPhone HEIC photo to 1MB?',
    'faq_3_answer' => ['type' => 'html', 'value' => '<p>The tool accepts JPG, PNG and WebP. iPhones usually convert photos to JPG automatically when you share or upload them; if you have a HEIC file, export it as JPG first, then compress it here.</p>'],
    'faq_4_question' => 'How do I compress an image to 2MB instead?',
    'faq_4_answer' => ['type' => 'html', 'value' => '<p>Choose <strong>Custom size</strong> and enter 2048 (KB). Any target from 5 KB to 20 MB is possible.</p>'],
    'faq_5_question' => 'Does compressing to 1MB change the dimensions?',
    'faq_5_answer' => ['type' => 'html', 'value' => '<p>Only if needed. The tool lowers quality first and resizes only when even the lowest quality is too large, which is rare at 1 MB. The result tells you if the dimensions changed.</p>'],
];
