<?php

/*
| Default content for the Photo Size Reducer for Online Forms tool. Every key can be edited in the admin; saved values win.
| Numbered keys (feature_1, how_to_step_1_title, benefit_1_title, faq_1_question, ...) form lists: add the next number
| to add an item, or clear the first part of an item to hide it.
*/

return [
    // Hero.
    'h1' => 'Reduce Photo Size for Online Application Forms',
    'intro' => ['type' => 'textarea', 'value' => 'Get your photo under the KB limit of an exam, job, admission or government application form. A 50 KB target and JPG output are preselected; change them to match your form.'],

    // Summary box and its example figure (also the page's social share image unless one is uploaded).
    'summary' => ['type' => 'textarea', 'value' => 'Read the form\'s photo rules first: file size (for example 20–50 KB), format (usually JPG) and pixel dimensions. Crop the photo to those dimensions, upload it here, set the same KB limit and select Compress Image. A photo at the right dimensions fits at a high quality; a full phone photo only fits by losing a lot of detail.'],
    'figure_alt' => ['type' => 'textarea', 'value' => 'Two crops of the same photo at the same file size: one kept at full resolution with low JPG quality, one resized first and saved at higher quality'],
    'figure_caption' => ['type' => 'textarea', 'value' => 'With the same 120 KB budget, a 2400 × 1600 photo needs JPG quality 31, while the same photo resized to 1200 × 800 fits at quality 87. Cropping or resizing to the dimensions a form asks for is the best way to keep the face sharp. Measured with the PicsCompressor server encoder.'],

    // Tool card text used in "All tools" grids.
    'card_description' => ['type' => 'textarea', 'value' => 'Get application and exam form photos under their KB limit, as JPG.'],

    // Structured data feature list.
    'feature_1' => 'Preset 50 KB target with JPG output; any target from 5 KB to 20 MB',
    'feature_2' => 'Lowers quality first, resizes only if needed',
    'feature_3' => 'Shows the exact final size, dimensions and quality',
    'feature_4' => 'Accepts JPG, PNG and WebP photos up to {max_upload_mb} MB',
    'feature_5' => 'Runs in your browser; the photo is not uploaded',

    // Introduction section.
    'why_heading' => 'What online forms ask for, and why photos get rejected',
    'why_body' => ['type' => 'html', 'value' => <<<'HTML'
<p>Application portals check uploaded photos automatically. A photo is usually rejected for one of four reasons:</p>
<ul>
    <li><strong>Too large</strong>: most forms set a maximum such as 50 KB, 100 KB or 200 KB.</li>
    <li><strong>Too small</strong>: some also set a minimum, such as 20 KB, so a blurry tiny file is refused too.</li>
    <li><strong>Wrong format</strong>: many accept only JPG or JPEG.</li>
    <li><strong>Wrong dimensions</strong>: some require exact pixel sizes or a portrait shape.</li>
</ul>
<p>This page handles the first three: set your limit, keep JPG output and the result screen tells you the exact size before you upload. For the fourth, crop the photo to the requested shape and size in your phone's or computer's photo editor first. The tool does not crop to exact dimensions, but it reduces them proportionally when a target cannot be met otherwise.</p>
HTML],

    // How-to steps.
    'how_to_heading' => 'How to prepare a photo for an online form',
    'how_to_step_1_title' => 'Crop to the requested size',
    'how_to_step_1_text' => ['type' => 'textarea', 'value' => 'Crop to head and shoulders, or to the exact pixel size the form gives, then add the photo here.'],
    'how_to_step_2_title' => 'Set the form\'s KB limit',
    'how_to_step_2_text' => ['type' => 'textarea', 'value' => '50 KB is preselected. Pick another preset or Custom size to match the form, then select Compress Image.'],
    'how_to_step_3_title' => 'Check and download',
    'how_to_step_3_text' => ['type' => 'textarea', 'value' => 'Make sure the face is clear and the size is inside the allowed range, then download the JPG.'],

    // Measured results.
    'section_1_heading' => 'Which pixel size fits your KB limit?',
    'section_1_body' => ['type' => 'html', 'value' => <<<'HTML'
<p>File size depends on dimensions and on how much detail the photo has. We saved a detailed test photo as JPG at quality 80 in different sizes:</p>
<table>
    <thead>
        <tr><th>Dimensions</th><th>JPG at quality 80</th><th>Fits a limit of</th></tr>
    </thead>
    <tbody>
        <tr><td>400 × 300</td><td>17.3 KB</td><td>20 KB</td></tr>
        <tr><td>600 × 450</td><td>32.7 KB</td><td>50 KB</td></tr>
        <tr><td>800 × 600</td><td>50.4 KB</td><td>100 KB, or 50 KB at a slightly lower quality (34.3 KB at quality 60)</td></tr>
        <tr><td>1200 × 900</td><td>97.6 KB</td><td>100 KB</td></tr>
        <tr><td>1600 × 1200</td><td>153 KB</td><td>200 KB</td></tr>
    </tbody>
</table>
<p>A typical passport-style photo on a plain background has much less detail than this test photo, so it fits the same limits at larger dimensions or a higher quality. Use the table as a safe starting point.</p>
<p class="text-sm">Measured with the PicsCompressor server encoder (PHP GD). Your browser may give slightly different sizes; the result screen always shows the real numbers.</p>
HTML],

    // Detailed guidance section.
    'details_heading' => 'Photo checklist for applications',
    'details_body' => ['type' => 'html', 'value' => <<<'HTML'
<ul>
    <li><strong>Background:</strong> plain and light, unless the form says otherwise. Patterned walls make files larger and are often not allowed.</li>
    <li><strong>Lighting:</strong> even, from the front, no shadows across the face. Dim photos are noisy and compress badly.</li>
    <li><strong>Framing:</strong> face centred, looking at the camera, head and shoulders visible.</li>
    <li><strong>File:</strong> JPG, inside the minimum and maximum size, at the requested dimensions.</li>
    <li><strong>Recent and unedited:</strong> do not use filters or beauty modes; many portals reject altered photos.</li>
</ul>
<p>The form's own instructions always win: background colour, photo age, glasses and framing rules differ between portals and countries, and this tool only handles the file size and format.</p>

<h3>Signature and documents for the same form</h3>
<p>Signatures need even smaller files; use the <a href="{url:tools.compress-signature}">signature compressor</a>. Scanned certificates and ID documents usually fit in <a href="{url:tools.compress-image-to-100kb}">100 KB</a> or <a href="{url:tools.compress-image-to-200kb}">200 KB</a> while staying readable.</p>

<h3>Rejected just under the limit?</h3>
<p>This tool counts 1 KB as 1,024 bytes; some portals count 1,000. Set a custom target a few KB below the limit, for example 48 KB for a 50 KB maximum.</p>
HTML],

    // Benefits grid. Icons are names from resources/views/components/ui/icon.blade.php.
    'benefits_heading' => 'Why use this photo size reducer?',
    'benefit_1_icon' => 'check-circle',
    'benefit_1_title' => 'Know before you submit',
    'benefit_1_text' => ['type' => 'textarea', 'value' => 'See the exact size, dimensions and quality before uploading to the portal.'],
    'benefit_2_icon' => 'target',
    'benefit_2_title' => 'Any KB limit',
    'benefit_2_text' => ['type' => 'textarea', 'value' => '50 KB is preset; choose 20, 100, 200 KB or any custom value.'],
    'benefit_3_icon' => 'smartphone',
    'benefit_3_title' => 'Works on your phone',
    'benefit_3_text' => ['type' => 'textarea', 'value' => 'Take the photo, compress it and upload it to the form from the same phone.'],
    'benefit_4_icon' => 'shield',
    'benefit_4_title' => 'Your photo stays private',
    'benefit_4_text' => ['type' => 'textarea', 'value' => 'Compression runs in your browser; personal photos are never uploaded or stored.'],

    // FAQs.
    'faq_1_question' => 'How do I reduce my photo size for an online application?',
    'faq_1_answer' => ['type' => 'html', 'value' => '<p>Crop the photo to what the form asks for, upload it here, set the form\'s KB limit (50 KB is preselected) and select <strong>Compress Image</strong>. Download the JPG once the size shown is within the allowed range.</p>'],
    'faq_2_question' => 'My form needs a photo between 20KB and 50KB. How do I hit that range?',
    'faq_2_answer' => ['type' => 'html', 'value' => '<p>Keep the 50 KB target: the tool aims just under it, so the result normally lands in the upper part of the range. If it comes out below 20 KB, raise the quality slider or use a larger crop.</p>'],
    'faq_3_question' => 'Can this tool resize my photo to exact pixel dimensions?',
    'faq_3_answer' => ['type' => 'html', 'value' => '<p>Not yet. Crop and resize to the exact dimensions in your photo editor first, then compress here. The tool keeps your dimensions unless it must reduce them to reach the size limit, and it tells you when it does.</p>'],
    'faq_4_question' => 'Why was my photo rejected even though it is under the limit?',
    'faq_4_answer' => ['type' => 'html', 'value' => '<p>Check the other rules: minimum size, JPG format, pixel dimensions and background. Also note that some portals count 1 KB as 1,000 bytes, so set a target a few KB under their limit.</p>'],
    'faq_5_question' => 'Is it safe to compress my ID photo here?',
    'faq_5_answer' => ['type' => 'html', 'value' => '<p>Yes. JPG compression runs entirely in your browser, so the photo never leaves your device, and embedded metadata such as GPS location is removed.</p>'],
];
