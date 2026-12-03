<?php

/*
| Default content for the Compress Image to 20KB tool. Every key can be edited in the admin; saved values win.
| Numbered keys (feature_1, how_to_step_1_title, benefit_1_title, faq_1_question, ...) form lists: add the next number
| to add an item, or clear the first part of an item to hide it.
*/

return [
    // Hero.
    'h1' => 'Compress Image to 20KB',
    'intro' => ['type' => 'textarea', 'value' => 'Get a signature, small photo or ID image under 20KB for an online form. The 20 KB target and JPG output are already set: upload, compress and download.'],

    // Summary box and its example figure (also the page's social share image unless one is uploaded).
    'summary' => ['type' => 'textarea', 'value' => 'Upload your image and select Compress Image; the 20 KB target is preselected. The tool lowers JPG quality first and reduces the dimensions only if quality alone is not enough. A tightly cropped signature on white paper usually fits without resizing; a full photo needs to be made much smaller.'],
    'figure_alt' => ['type' => 'textarea', 'value' => 'A handwritten signature scan compressed to under 20 KB as a JPG, with the pen strokes still sharp'],
    'figure_caption' => ['type' => 'textarea', 'value' => 'A 1500 × 600 signature scan (159 KB) compressed with a 20 KB target: 19.9 KB at the full 1500 × 600 pixels, JPG quality 39, with no resizing needed. Measured with the PicsCompressor server compressor, which uses the same quality-then-resize approach as the in-browser tool.'],

    // Tool card text used in "All tools" grids.
    'card_description' => ['type' => 'textarea', 'value' => 'Get signatures, ID images and thumbnails under 20KB for online forms.'],

    // Structured data feature list.
    'feature_1' => 'Preset 20 KB target with JPG output',
    'feature_2' => 'Lowers quality first, resizes only if needed',
    'feature_3' => 'Shows the exact final size and dimensions',
    'feature_4' => 'Works with JPG, PNG and WebP up to {max_upload_mb} MB',
    'feature_5' => 'Runs in your browser; the image is not uploaded',

    // Introduction section.
    'why_heading' => 'What fits in 20KB?',
    'why_body' => ['type' => 'html', 'value' => <<<'HTML'
<p>20 KB is a very small budget, about 20,000 bytes. It is common for <strong>signature uploads</strong> on job, exam and government application portals, and for tiny thumbnails or ID images. What fits depends on how much detail the image has:</p>
<ul>
    <li><strong>Signatures and stamps</strong>: dark ink on plain white paper compresses extremely well. In our test a 1500 × 600 signature scan fitted at full size.</li>
    <li><strong>Passport-style photos</strong>: a face on a plain background fits once the image is a few hundred pixels wide.</li>
    <li><strong>Full photos and scenes</strong>: lots of detail, so the tool has to reduce the dimensions substantially. Crop first to keep what matters.</li>
</ul>
<p>JPG output is preselected because forms accept it everywhere and it reaches small sizes most easily. Your image is compressed in your browser and is not uploaded.</p>
HTML],

    // How-to steps.
    'how_to_heading' => 'How to compress an image to 20KB',
    'how_to_step_1_title' => 'Crop and add your image',
    'how_to_step_1_text' => ['type' => 'textarea', 'value' => 'Crop away empty margins first, then drop the file here or choose it from your device.'],
    'how_to_step_2_title' => 'Compress with the 20 KB target',
    'how_to_step_2_text' => ['type' => 'textarea', 'value' => 'The target and JPG output are already set. Select Compress Image.'],
    'how_to_step_3_title' => 'Check and download',
    'how_to_step_3_text' => ['type' => 'textarea', 'value' => 'Make sure the signature or face is still clear, check the size shown, and download.'],

    // Detailed guidance section.
    'details_heading' => 'Tips for a clean 20KB result',
    'details_body' => ['type' => 'html', 'value' => <<<'HTML'
<h3>Signatures</h3>
<ul>
    <li>Sign with a dark pen on plain white paper, and scan or photograph it in good, even light.</li>
    <li>Crop tightly around the signature. Empty paper still costs bytes, and shadows or paper texture cost more.</li>
    <li>If the form gives pixel dimensions, such as 140 × 60, resize to them first; a small image can keep a high quality within 20 KB.</li>
</ul>

<h3>Photos</h3>
<ul>
    <li>Crop to the head and shoulders and use a plain, light background. Busy backgrounds use up the budget.</li>
    <li>Expect the tool to reduce the dimensions. That is normal: at 20 KB a smaller image at a decent quality looks better than a large one full of blocks.</li>
    <li>If the result looks blocky, the form probably allows a larger file; check whether <a href="{url:tools.compress-image-to-50kb}">50KB</a> is accepted.</li>
</ul>

<h3>"File too large" even though it says under 20 KB?</h3>
<p>This tool counts 1 KB as 1,024 bytes. Some sites count 1,000 bytes, so their 20 KB limit is 20,000 bytes rather than 20,480. If a file very close to the limit is rejected, open <strong>Custom size</strong> and enter 19.</p>

<p>Need 10 KB, or a step-by-step guide for signatures? See the <a href="{url:tools.compress-signature}">signature compressor</a>.</p>

<h3>Other sizes</h3>
<p>Need a different limit? Try <a href="{url:tools.compress-image-to-50kb}">compress to 50 KB</a>, or use the <a href="{url:home}">image compressor</a> to set any size from 5 KB to 20 MB.</p>
HTML],

    // Benefits grid. Icons are names from resources/views/components/ui/icon.blade.php.
    'benefits_heading' => 'Why use this 20KB compressor?',
    'benefit_1_icon' => 'target',
    'benefit_1_title' => 'Ready-made target',
    'benefit_1_text' => ['type' => 'textarea', 'value' => '20 KB and JPG output are already selected, so it is one click.'],
    'benefit_2_icon' => 'pencil',
    'benefit_2_title' => 'Clear signatures',
    'benefit_2_text' => ['type' => 'textarea', 'value' => 'Quality is lowered before size, so pen strokes stay sharp where possible.'],
    'benefit_3_icon' => 'check-circle',
    'benefit_3_title' => 'Exact result shown',
    'benefit_3_text' => ['type' => 'textarea', 'value' => 'See the final size and dimensions before you upload anything to a form.'],
    'benefit_4_icon' => 'lock',
    'benefit_4_title' => 'Private',
    'benefit_4_text' => ['type' => 'textarea', 'value' => 'Your signature or ID image is compressed on your device, not on a server.'],

    // FAQs.
    'faq_1_question' => 'How do I reduce a signature to 20KB?',
    'faq_1_answer' => ['type' => 'html', 'value' => '<p>Crop the scan tightly around the signature, upload it here and select <strong>Compress Image</strong>. The 20 KB target is preset. Dark ink on white paper usually fits at full size with clear strokes.</p>'],
    'faq_2_question' => 'Can I compress a photo to 20KB without it looking bad?',
    'faq_2_answer' => ['type' => 'html', 'value' => '<p>Yes, if it is small enough. Crop to the subject and use a plain background; the tool then reduces the dimensions so it can keep a reasonable quality. A full-resolution phone photo cannot look good at 20 KB.</p>'],
    'faq_3_question' => 'Can I get the image under 10KB or 15KB instead?',
    'faq_3_answer' => ['type' => 'html', 'value' => '<p>Yes. Select <strong>Custom size</strong> and enter any value from 5 KB upward. Very small targets work best for signatures and tiny thumbnails.</p>'],
    'faq_4_question' => 'Why is the result 19.8 KB and not exactly 20 KB?',
    'faq_4_answer' => ['type' => 'html', 'value' => '<p>Image encoders cannot produce an exact byte count, so the tool picks the best result that stays under your target. A file just under the limit is what forms need.</p>'],
    'faq_5_question' => 'Should I use JPG or PNG for a 20KB signature?',
    'faq_5_answer' => ['type' => 'html', 'value' => '<p>JPG, unless the form asks for PNG. JPG reaches small sizes far more easily and is accepted almost everywhere. If PNG is required, choose <strong>Same as original</strong> with a PNG upload.</p>'],
];
