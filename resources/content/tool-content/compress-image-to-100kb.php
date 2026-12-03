<?php

/*
| Default content for the Compress Image to 100KB tool. Every key can be edited in the admin; saved values win.
| Numbered keys (feature_1, how_to_step_1_title, benefit_1_title, faq_1_question, ...) form lists: add the next number
| to add an item, or clear the first part of an item to hide it.
*/

return [
    // Hero.
    'h1' => 'Compress Image to 100KB',
    'intro' => ['type' => 'textarea', 'value' => 'Get a photo, ID picture or scanned document under 100KB for an application form or upload portal. The 100 KB target and JPG output are preselected.'],

    // Summary box and its example figure (also the page's social share image unless one is uploaded).
    'summary' => ['type' => 'textarea', 'value' => 'Upload your image and select Compress Image; 100 KB is already selected. Documents and portraits usually fit without resizing. Large, detailed photos may be reduced in size so they can keep a reasonable quality. Always zoom in on text or faces before you download and submit.'],
    'figure_alt' => ['type' => 'textarea', 'value' => 'A scanned A4 application form compressed to under 100 KB as a JPG, with a 100% crop showing the text is still readable'],
    'figure_caption' => ['type' => 'textarea', 'value' => 'A 1240 × 1754 A4 document scan (653 KB) compressed with a 100 KB target: 96.7 KB at the full 1240 × 1754 pixels, JPG quality 15, and the text is still readable at 100% zoom. Measured with the PicsCompressor server compressor, which uses the same quality-then-resize approach as the in-browser tool.'],

    // Tool card text used in "All tools" grids.
    'card_description' => ['type' => 'textarea', 'value' => 'Get photos, ID pictures and document scans under 100KB for upload forms.'],

    // Structured data feature list.
    'feature_1' => 'Preset 100 KB target with JPG output',
    'feature_2' => 'Lowers quality first, resizes only if needed',
    'feature_3' => 'Shows the exact final size and dimensions',
    'feature_4' => 'Works with JPG, PNG and WebP up to {max_upload_mb} MB',
    'feature_5' => 'Runs in your browser; the image is not uploaded',

    // Introduction section.
    'why_heading' => 'Photos and documents under 100KB',
    'why_body' => ['type' => 'html', 'value' => <<<'HTML'
<p>100 KB is the limit you meet most often: job and university applications, visa and ID portals, HR systems and school forms frequently cap photos or document scans at 100 KB. It is enough for a clear portrait or a readable one-page scan, if the image is prepared well.</p>
<p>We tested two typical uploads with the same compressor this page uses:</p>
<ul>
    <li>An <strong>A4 document scan</strong> (1240 × 1754, 653 KB) fitted in 96.7 KB at full size, with the text still readable.</li>
    <li>A <strong>12-megapixel phone photo</strong> (4000 × 3000, 2.61 MB) fitted in 93.9 KB after the tool reduced it to 3142 × 2356.</li>
</ul>
<p>The photo needed resizing because a scene full of detail at 12 megapixels has far more information than 100 KB can hold. Cropping it first would have kept more quality.</p>
HTML],

    // How-to steps.
    'how_to_heading' => 'How to compress an image to 100KB',
    'how_to_step_1_title' => 'Add your photo or scan',
    'how_to_step_1_text' => ['type' => 'textarea', 'value' => 'Upload a JPG, PNG or WebP. For documents, scan at 150–200 DPI rather than 600.'],
    'how_to_step_2_title' => 'Compress to 100 KB',
    'how_to_step_2_text' => ['type' => 'textarea', 'value' => 'The target and JPG output are set. Select Compress Image.'],
    'how_to_step_3_title' => 'Check readability and download',
    'how_to_step_3_text' => ['type' => 'textarea', 'value' => 'Zoom in on small text or the face, check the size shown, then download.'],

    // Detailed guidance section.
    'details_heading' => 'Getting the best 100KB result',
    'details_body' => ['type' => 'html', 'value' => <<<'HTML'
<h3>Document scans</h3>
<ul>
    <li><strong>Scan at 150–200 DPI.</strong> An A4 page at 150 DPI is about 1240 × 1754 pixels, which is plenty for reading on screen and fits in 100 KB.</li>
    <li><strong>Use good light and a flat page</strong> if you photograph it with your phone. Shadows and grey paper texture cost bytes.</li>
    <li><strong>One page per file.</strong> Multi-page documents rarely fit in 100 KB as images.</li>
</ul>

<h3>Passport and ID-style photos</h3>
<ul>
    <li>Crop to the head and shoulders and keep the background plain.</li>
    <li>If the form specifies pixel dimensions, resize to them first. A portrait around 600 × 800 pixels usually fits with high quality.</li>
    <li>Check the form's own rules on background colour and framing; this tool only handles the file size.</li>
</ul>

<h3>Rejected even though it is under 100 KB?</h3>
<p>This tool counts 1 KB as 1,024 bytes, so its 100 KB is 102,400 bytes. Some portals count 1 KB as 1,000 bytes. If a file very close to the limit is rejected, choose <strong>Custom size</strong> and enter 95.</p>

<p>For the photo, signature and documents of one application, see the <a href="{url:tools.compress-photo-for-online-form}">photo size reducer for online forms</a>.</p>

<h3>Other sizes</h3>
<p>Need a different limit? Try <a href="{url:tools.compress-image-to-50kb}">compress to 50 KB</a> or <a href="{url:tools.compress-image-to-200kb}">compress to 200 KB</a>, or use the <a href="{url:home}">image compressor</a> to set any size from 5 KB to 20 MB.</p>
HTML],

    // Benefits grid. Icons are names from resources/views/components/ui/icon.blade.php.
    'benefits_heading' => 'Why use this 100KB compressor?',
    'benefit_1_icon' => 'file',
    'benefit_1_title' => 'Readable documents',
    'benefit_1_text' => ['type' => 'textarea', 'value' => 'Scans keep their full size where possible, so small text stays legible.'],
    'benefit_2_icon' => 'target',
    'benefit_2_title' => 'Preset for forms',
    'benefit_2_text' => ['type' => 'textarea', 'value' => '100 KB and JPG, the most widely accepted format, are already selected.'],
    'benefit_3_icon' => 'check-circle',
    'benefit_3_title' => 'Know before you upload',
    'benefit_3_text' => ['type' => 'textarea', 'value' => 'The result states the final size and whether the target was reached.'],
    'benefit_4_icon' => 'shield',
    'benefit_4_title' => 'Your documents stay private',
    'benefit_4_text' => ['type' => 'textarea', 'value' => 'Compression runs in your browser; ID scans are never uploaded or stored.'],

    // FAQs.
    'faq_1_question' => 'How do I compress a photo to 100KB?',
    'faq_1_answer' => ['type' => 'html', 'value' => '<p>Upload it on this page and select <strong>Compress Image</strong>. The 100 KB target and JPG output are preselected. The tool lowers the quality first and only reduces the dimensions if that is not enough.</p>'],
    'faq_2_question' => 'Can I compress a scanned document to 100KB and keep it readable?',
    'faq_2_answer' => ['type' => 'html', 'value' => '<p>Usually, yes. In our test an A4 scan at 1240 × 1754 pixels fitted in 96.7 KB at full size with readable text. Scanning at 150–200 DPI and cropping the margins helps.</p>'],
    'faq_3_question' => 'Is it safe to compress ID documents here?',
    'faq_3_answer' => ['type' => 'html', 'value' => '<p>JPG compression runs entirely in your browser, so the image is not sent to our server. Nothing is stored, and embedded metadata such as GPS location is removed.</p>'],
    'faq_4_question' => 'What if I need 100KB as a PDF?',
    'faq_4_answer' => ['type' => 'html', 'value' => '<p>This tool creates image files (JPG, PNG or WebP). Compress the scan here first, then use your device\'s print-to-PDF or a PDF tool; a smaller image makes a smaller PDF.</p>'],
    'faq_5_question' => 'Why does my 100KB photo look blurry?',
    'faq_5_answer' => ['type' => 'html', 'value' => '<p>A large, detailed photo has to lose a lot of information to fit. Crop to the subject or resize to the dimensions the form needs before compressing, so the budget goes to the part that matters.</p>'],
];
