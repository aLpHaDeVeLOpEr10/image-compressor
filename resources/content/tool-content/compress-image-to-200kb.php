<?php

/*
| Default content for the Compress Image to 200KB tool. Every key can be edited in the admin; saved values win.
| Numbered keys (feature_1, how_to_step_1_title, benefit_1_title, faq_1_question, ...) form lists: add the next number
| to add an item, or clear the first part of an item to hide it.
*/

return [
    // Hero.
    'h1' => 'Compress Image to 200KB',
    'intro' => ['type' => 'textarea', 'value' => 'Reduce an image to 200KB for document uploads, marketplace listings, CMS limits and web pages. The 200 KB target and JPG output are preselected.'],

    // Summary box and its example figure (also the page's social share image unless one is uploaded).
    'summary' => ['type' => 'textarea', 'value' => 'Upload your image and select Compress Image; 200 KB is already selected. Most photos fit at full resolution, but a 12-megapixel photo only does so at a low quality. For web pages, resizing to the width the image is shown at gives a far better result for the same 200 KB.'],
    'figure_alt' => ['type' => 'textarea', 'value' => 'A 12-megapixel landscape test photo compressed with a 200 KB target, shown with its measured size, dimensions and quality'],
    'figure_caption' => ['type' => 'textarea', 'value' => 'A 4000 × 3000 photo (2.61 MB) compressed with a 200 KB target: 194 KB at the full 4000 × 3000 pixels, but only at JPG quality 16. Resizing to a typical web width first would allow a much higher quality for the same size. Measured with the PicsCompressor server compressor.'],

    // Tool card text used in "All tools" grids.
    'card_description' => ['type' => 'textarea', 'value' => 'Reduce images to 200KB for documents, listings and web pages.'],

    // Structured data feature list.
    'feature_1' => 'Preset 200 KB target with JPG output',
    'feature_2' => 'Lowers quality first, resizes only if needed',
    'feature_3' => 'Shows the exact final size and dimensions',
    'feature_4' => 'Works with JPG, PNG and WebP up to {max_upload_mb} MB',
    'feature_5' => 'Runs in your browser; the image is not uploaded',

    // Introduction section.
    'why_heading' => 'Who needs images under 200KB?',
    'why_body' => ['type' => 'html', 'value' => <<<'HTML'
<p>200 KB is a common ceiling for <strong>document uploads</strong> (certificates, bills, proof of address), for <strong>marketplace and classified listings</strong>, and for images in content management systems and email newsletters. It is also a sensible budget for a large image on a web page.</p>
<p>At 200 KB, documents and portraits come out clean. Full-size phone photos fit too, but the quality has to drop a long way, as our 12-megapixel test shows: 194 KB at quality 16. That is where resizing makes the difference.</p>
HTML],

    // How-to steps.
    'how_to_heading' => 'How to compress an image to 200KB',
    'how_to_step_1_title' => 'Add your image',
    'how_to_step_1_text' => ['type' => 'textarea', 'value' => 'Drop a JPG, PNG or WebP here, or choose it from your device.'],
    'how_to_step_2_title' => 'Compress to 200 KB',
    'how_to_step_2_text' => ['type' => 'textarea', 'value' => 'The target and JPG output are set. Select Compress Image.'],
    'how_to_step_3_title' => 'Review and download',
    'how_to_step_3_text' => ['type' => 'textarea', 'value' => 'Check the quality reported on the result; if it is very low, resize first and try again.'],

    // Detailed guidance section.
    'details_heading' => 'Better quality at 200KB',
    'details_body' => ['type' => 'html', 'value' => <<<'HTML'
<h3>Match the size to where the image is shown</h3>
<p>A web page rarely shows an image wider than 1200–1600 pixels, yet phone photos are 4000 pixels wide. In one of our tests with a 120 KB budget, a 2400 × 1600 photo needed JPG quality 31, while the same photo at 1200 × 800 fitted at quality 87. At 200 KB, a photo resized to around 1600 pixels wide usually keeps a high quality.</p>

<h3>Quick guide</h3>
<table>
    <thead>
        <tr><th>Image</th><th>Typical result at 200 KB</th></tr>
    </thead>
    <tbody>
        <tr><td>Document scan, A4 at 150 DPI</td><td>Full size, clearly readable</td></tr>
        <tr><td>Portrait or product photo, cropped</td><td>High quality, no resizing</td></tr>
        <tr><td>12-megapixel landscape photo</td><td>Full size at very low quality, or resized for a cleaner look</td></tr>
        <tr><td>Screenshot with text</td><td>Often better as compressed PNG or WebP</td></tr>
    </tbody>
</table>

<h3>For websites, consider WebP</h3>
<p>If the image is for your own site, WebP usually looks better than JPG at the same size. Use the <a href="{url:tools.jpg-to-webp}">JPG to WebP converter</a>, or switch the output format to WebP here.</p>

<h3>Other sizes</h3>
<p>Need a different limit? Try <a href="{url:tools.compress-image-to-100kb}">compress to 100 KB</a> or <a href="{url:tools.compress-image-to-500kb}">compress to 500 KB</a>, or use the <a href="{url:home}">image compressor</a> to set any size from 5 KB to 20 MB.</p>
HTML],

    // Benefits grid. Icons are names from resources/views/components/ui/icon.blade.php.
    'benefits_heading' => 'Why use this 200KB compressor?',
    'benefit_1_icon' => 'target',
    'benefit_1_title' => 'Preset target',
    'benefit_1_text' => ['type' => 'textarea', 'value' => '200 KB and JPG output are ready, so you only upload and compress.'],
    'benefit_2_icon' => 'gauge',
    'benefit_2_title' => 'Lighter pages',
    'benefit_2_text' => ['type' => 'textarea', 'value' => 'Images under 200 KB load quickly, even on mobile connections.'],
    'benefit_3_icon' => 'sliders',
    'benefit_3_title' => 'Switch format',
    'benefit_3_text' => ['type' => 'textarea', 'value' => 'Change the output to WebP for websites or keep JPG for forms.'],
    'benefit_4_icon' => 'lock',
    'benefit_4_title' => 'Nothing stored',
    'benefit_4_text' => ['type' => 'textarea', 'value' => 'Compression runs on your device; the image is never kept.'],

    // FAQs.
    'faq_1_question' => 'How do I reduce an image to 200KB?',
    'faq_1_answer' => ['type' => 'html', 'value' => '<p>Upload it on this page and select <strong>Compress Image</strong>. The 200 KB target and JPG output are preselected, and the result shows the exact size before you download.</p>'],
    'faq_2_question' => 'Will my photo stay full resolution at 200KB?',
    'faq_2_answer' => ['type' => 'html', 'value' => '<p>Usually yes, because the tool lowers quality before it resizes. For a 12-megapixel photo that means a very low quality, so resizing to the size you actually need often looks better.</p>'],
    'faq_3_question' => 'What is the best format for a 200KB web image?',
    'faq_3_answer' => ['type' => 'html', 'value' => '<p>WebP, if your site supports it, which all current browsers do. Keep JPG for upload forms and email, where it is accepted everywhere.</p>'],
    'faq_4_question' => 'Can I compress a PDF to 200KB here?',
    'faq_4_answer' => ['type' => 'html', 'value' => '<p>No, this tool works with JPG, PNG and WebP images. If your document is a photo or scan, compress the image here and then create the PDF from it.</p>'],
    'faq_5_question' => 'The site rejected my 199 KB file. Why?',
    'faq_5_answer' => ['type' => 'html', 'value' => '<p>Some sites count 1 KB as 1,000 bytes, so their 200 KB limit is 200,000 bytes, while this tool counts 1,024. Choose <strong>Custom size</strong> and enter 190 to stay safely under both.</p>'],
];
