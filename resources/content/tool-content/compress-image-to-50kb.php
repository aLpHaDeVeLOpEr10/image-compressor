<?php

/*
| Default content for the Compress Image to 50KB tool. Every key can be edited in the admin; saved values win.
| Numbered keys (feature_1, how_to_step_1_title, benefit_1_title, faq_1_question, ...) form lists: add the next number
| to add an item, or clear the first part of an item to hide it.
*/

return [
    // Hero.
    'h1' => 'Compress Image to 50KB',
    'intro' => ['type' => 'textarea', 'value' => 'Reduce a photo to 50KB or less for exam and job applications, profile pictures and avatars. The 50 KB target and JPG output are preselected.'],

    // Summary box and its example figure (also the page's social share image unless one is uploaded).
    'summary' => ['type' => 'textarea', 'value' => 'Upload the photo and select Compress Image; 50 KB is already selected. For the best-looking result, crop the photo to what the form needs before compressing: a large phone photo only fits in 50 KB at a very low quality or after a big reduction in size, while a cropped portrait fits comfortably.'],
    'figure_alt' => ['type' => 'textarea', 'value' => 'A 12-megapixel landscape test photo compressed with a 50 KB target, shown with its measured size, dimensions and quality'],
    'figure_caption' => ['type' => 'textarea', 'value' => 'A 4000 × 3000 photo (2.61 MB) compressed with a 50 KB target: 49.8 KB at 1998 × 1499 pixels, JPG quality 12. Quality alone was not enough, so the tool halved the dimensions. Cropping first leaves more of the budget for the part you need. Measured with the PicsCompressor server compressor.'],

    // Tool card text used in "All tools" grids.
    'card_description' => ['type' => 'textarea', 'value' => 'Reduce photos to 50KB for exam forms, applications and avatars.'],

    // Structured data feature list.
    'feature_1' => 'Preset 50 KB target with JPG output',
    'feature_2' => 'Lowers quality first, resizes only if needed',
    'feature_3' => 'Shows the exact final size and dimensions',
    'feature_4' => 'Works with JPG, PNG and WebP up to {max_upload_mb} MB',
    'feature_5' => 'Runs in your browser; the image is not uploaded',

    // Introduction section.
    'why_heading' => 'Where a 50KB limit comes up',
    'why_body' => ['type' => 'html', 'value' => <<<'HTML'
<p>50 KB is one of the most common limits on online application forms, especially for the applicant photo in exam, admission and recruitment portals. Forum avatars, intranet profile pictures and small product thumbnails often have similar limits.</p>
<p>A modern phone photo is 2–5 MB, so it has to shrink 40 to 100 times. The tool does that in two stages: it lowers the JPG quality first, and if even the lowest quality is too large, it reduces the width and height until the file fits. The result screen tells you the final size, dimensions and whether the target was reached.</p>
HTML],

    // How-to steps.
    'how_to_heading' => 'How to compress a photo to 50KB',
    'how_to_step_1_title' => 'Crop the photo',
    'how_to_step_1_text' => ['type' => 'textarea', 'value' => 'Crop to the face or subject in your phone\'s editor, then add the image here.'],
    'how_to_step_2_title' => 'Compress to 50 KB',
    'how_to_step_2_text' => ['type' => 'textarea', 'value' => 'The 50 KB target and JPG output are set. Select Compress Image.'],
    'how_to_step_3_title' => 'Check the face and download',
    'how_to_step_3_text' => ['type' => 'textarea', 'value' => 'Zoom in on eyes and edges with the slider; if it looks blocky, crop tighter and try again.'],

    // Detailed guidance section.
    'details_heading' => 'Getting a sharp photo at 50KB',
    'details_body' => ['type' => 'html', 'value' => <<<'HTML'
<h3>Smaller dimensions beat lower quality</h3>
<p>The same byte budget looks very different depending on the image size. In one of our tests with a 120 KB budget, a 2400 × 1600 photo needed JPG quality 31, while the same photo at 1200 × 800 fitted at quality 87. At 50 KB the effect is even stronger. If the form lists pixel dimensions, such as 200 × 230 or 600 × 600, resize to them before compressing.</p>

<h3>Photo checklist for application forms</h3>
<ul>
    <li>Use a plain, light background; patterned walls and shadows waste bytes.</li>
    <li>Face the camera in even light; noise from dim photos is hard to compress.</li>
    <li>Keep JPG output, which almost every portal accepts.</li>
    <li>Check the requested dimensions and file size range: some forms also set a minimum, such as 20–50 KB.</li>
</ul>

<h3>If the portal says the file is too big</h3>
<p>This tool counts 1 KB as 1,024 bytes, so its 50 KB is 51,200 bytes. If a portal counts 1,000 bytes and rejects a file that is very close to the limit, choose <strong>Custom size</strong> and enter 48.</p>

<p>Preparing a whole application? The <a href="{url:tools.compress-photo-for-online-form}">photo size reducer for online forms</a> shows which pixel sizes fit each KB limit, and the <a href="{url:tools.compress-signature}">signature compressor</a> handles the signature.</p>

<h3>Other sizes</h3>
<p>Need a different limit? Try <a href="{url:tools.compress-image-to-20kb}">compress to 20 KB</a> or <a href="{url:tools.compress-image-to-100kb}">compress to 100 KB</a>, or use the <a href="{url:home}">image compressor</a> to set any size from 5 KB to 20 MB.</p>
HTML],

    // Benefits grid. Icons are names from resources/views/components/ui/icon.blade.php.
    'benefits_heading' => 'Why use this 50KB compressor?',
    'benefit_1_icon' => 'target',
    'benefit_1_title' => 'One click to 50 KB',
    'benefit_1_text' => ['type' => 'textarea', 'value' => 'The target and output format are preset for application forms.'],
    'benefit_2_icon' => 'smartphone',
    'benefit_2_title' => 'Works on your phone',
    'benefit_2_text' => ['type' => 'textarea', 'value' => 'Pick the photo from your gallery and download the result straight back.'],
    'benefit_3_icon' => 'eye',
    'benefit_3_title' => 'See before you submit',
    'benefit_3_text' => ['type' => 'textarea', 'value' => 'Compare with the original and check the exact size and dimensions.'],
    'benefit_4_icon' => 'lock',
    'benefit_4_title' => 'Stays private',
    'benefit_4_text' => ['type' => 'textarea', 'value' => 'Your photo is compressed in your browser and never stored.'],

    // FAQs.
    'faq_1_question' => 'How do I reduce my photo size to 50KB?',
    'faq_1_answer' => ['type' => 'html', 'value' => '<p>Upload the photo on this page and select <strong>Compress Image</strong>. The 50 KB target and JPG output are already selected. Download the result once the size shown is under 50 KB.</p>'],
    'faq_2_question' => 'What pixel size is a 50KB photo?',
    'faq_2_answer' => ['type' => 'html', 'value' => '<p>There is no fixed answer: file size depends on detail as well as dimensions. A cropped portrait on a plain background can fit at several hundred pixels wide with good quality; a detailed landscape needs to be much smaller or lower quality.</p>'],
    'faq_3_question' => 'My form needs between 20KB and 50KB. Will this work?',
    'faq_3_answer' => ['type' => 'html', 'value' => '<p>Yes. The tool aims just under the target, so a 50 KB target normally lands in the upper part of that range. If the result is below the minimum, raise the quality slider or use a larger crop.</p>'],
    'faq_4_question' => 'Can I compress a PNG to 50KB?',
    'faq_4_answer' => ['type' => 'html', 'value' => '<p>Yes. With JPG output selected, the PNG is converted and compressed in one step. Transparent areas become white, which is what most photo forms expect.</p>'],
    'faq_5_question' => 'Will the image be resized?',
    'faq_5_answer' => ['type' => 'html', 'value' => '<p>Only if needed. The tool always tries lower quality first and reduces the dimensions only when even the lowest quality is too large. The result screen tells you if it resized and to what.</p>'],
];
