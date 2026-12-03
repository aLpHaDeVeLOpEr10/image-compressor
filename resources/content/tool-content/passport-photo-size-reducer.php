<?php

/*
| Default content for the Passport Photo Size Reducer tool. Every key can be edited in the admin; saved values win.
| Numbered keys (feature_1, how_to_step_1_title, benefit_1_title, faq_1_question, ...) form lists: add the next number
| to add an item, or clear the first part of an item to hide it.
| Official requirements quoted below were checked on 3 December 2026; re-check the linked sources when updating.
*/

return [
    // Hero.
    'h1' => 'Passport Photo Size Reducer',
    'intro' => ['type' => 'textarea', 'value' => 'Crop a photo to a passport or visa shape, set the pixel size and keep the file under the limit of an online application. Choose a shape, frame your face with the zoom and position sliders, and download a JPG.'],

    // Summary box and its example figure (also the page's social share image unless one is uploaded).
    'summary' => ['type' => 'textarea', 'value' => 'Check your country\'s official photo rules first. Then upload a photo taken against a plain, light background, choose the shape (35 × 45 mm is preselected), frame your head and shoulders, and select Compress Image. Some countries, including Canada, accept only the original, unedited camera file online: do not crop or compress a photo for those.'],
    'figure_alt' => ['type' => 'textarea', 'value' => 'Two crops of the same photo at the same file size: one kept at full resolution with low JPG quality, one resized first and saved at higher quality'],
    'figure_caption' => ['type' => 'textarea', 'value' => 'Cropping and resizing first leaves more of the file size for detail: with a 120 KB budget, a 2400 × 1600 photo needs JPG quality 31, but the same photo at 1200 × 800 fits at quality 87. Measured with the PicsCompressor server encoder.'],

    // Tool card text used in "All tools" grids.
    'card_description' => ['type' => 'textarea', 'value' => 'Crop to a passport shape, set the pixels and fit the KB limit of an online form.'],

    // Structured data feature list.
    'feature_1' => 'Passport shapes: 35 × 45 mm, 600 × 750 px and 2 × 2 in square',
    'feature_2' => 'Zoom and position sliders with a live preview of the crop',
    'feature_3' => 'Any pixel size, plus an optional file size target in KB',
    'feature_4' => 'JPG output at high quality',
    'feature_5' => 'Runs in your browser; the photo is not uploaded',

    // Introduction section.
    'why_heading' => 'What passport photo rules actually say',
    'why_body' => ['type' => 'html', 'value' => <<<'HTML'
<p>Every country sets its own rules, and they differ in shape, pixel size, file size and whether you may edit the photo at all. Two examples from official government pages:</p>
<table>
    <thead>
        <tr><th></th><th>United Kingdom, online application</th><th>Canada, digital photo</th></tr>
    </thead>
    <tbody>
        <tr><td>Pixel size</td><td>At least 600 pixels wide and 750 tall</td><td>At least 1,200 × 1,800, no larger than 3,000 × 4,500, 3:2 portrait</td></tr>
        <tr><td>File size</td><td>At least 50 KB, no more than 10 MB</td><td>Between 200 KB and 5 MB</td></tr>
        <tr><td>Format</td><td>Not stated</td><td>JPEG</td></tr>
        <tr><td>Background</td><td>Plain, light-coloured</td><td>Plain white or light-coloured</td></tr>
        <tr><td>Printed photo</td><td>45 mm high × 35 mm wide</td><td>50 mm wide × 70 mm high</td></tr>
        <tr><td>Editing</td><td>See GOV.UK</td><td>Must be saved directly from the original camera file; altered photos are not accepted</td></tr>
    </tbody>
</table>
<p>Sources: <a href="https://www.gov.uk/photos-for-passports" rel="noopener" target="_blank">GOV.UK, Photos for passports</a> and <a href="https://www.canada.ca/en/immigration-refugees-citizenship/services/canadian-passports/photos.html" rel="noopener" target="_blank">Government of Canada, Passport photos</a>, checked 3 December 2026. Rules change, so always read your own country's official page before you submit.</p>
<p><strong>Use this tool only where editing is allowed.</strong> It is useful for visa, exam, ID-card and membership forms that ask you to upload a photo of a certain shape and size, and for passport services that let you crop your own digital photo. Where a government requires the original camera file, as Canada does, submit that file unchanged.</p>
HTML],

    // How-to steps.
    'how_to_heading' => 'How to make a passport-size photo for an online form',
    'how_to_step_1_title' => 'Take a suitable photo',
    'how_to_step_1_text' => ['type' => 'textarea', 'value' => 'Plain light background, even light, facing the camera, with space around your head and shoulders.'],
    'how_to_step_2_title' => 'Choose the shape and frame it',
    'how_to_step_2_text' => ['type' => 'textarea', 'value' => 'Pick a shape or type the pixel size, then zoom and move the crop until your face is centred.'],
    'how_to_step_3_title' => 'Set the file size and download',
    'how_to_step_3_text' => ['type' => 'textarea', 'value' => 'If the form has a KB limit, choose it under Target size. Select Compress Image and download the JPG.'],

    // Detailed guidance section.
    'details_heading' => 'Shapes, pixels and file size',
    'details_body' => ['type' => 'html', 'value' => <<<'HTML'
<h3>From millimetres to pixels</h3>
<p>Print sizes are in millimetres or inches; online forms want pixels. Pixels = size in inches × resolution, where 1 inch is 25.4 mm. At 300 pixels per inch, a 35 × 45 mm photo is about 413 × 531 pixels, and a 2 × 2 inch photo is 600 × 600. The presets use larger sizes with the same shapes, so they stay sharp:</p>
<ul>
    <li><strong>35 × 45 mm · 700 × 900</strong>: the 35 × 45 mm shape (7:9) used for many passport and visa photos.</li>
    <li><strong>600 × 750 px</strong>: the minimum size for a UK online passport photo, as stated on GOV.UK.</li>
    <li><strong>2 × 2 in · 600 × 600 or 1200 × 1200</strong>: square photos, used by countries that ask for a 2 × 2 inch format.</li>
</ul>
<p>Need a different shape? Type the width and height your form asks for; the crop follows that shape.</p>

<h3>File size limits work both ways</h3>
<p>Many forms set a minimum as well as a maximum: GOV.UK, for example, asks for at least 50 KB. Keep the quality high (90% is preselected) and use a target only for the maximum. If the result is below a minimum, raise the quality or use a larger pixel size.</p>

<h3>What a cropping tool cannot fix</h3>
<p>Officials check more than size: head position and size in the frame, lighting, shadows, expression, glasses and background. Framing helps with head position, but it cannot fix a photo that breaks these rules, so take a new photo if needed. For signatures and other documents on the same form, use the <a href="{url:tools.compress-signature}">signature compressor</a> and the <a href="{url:tools.compress-photo-for-online-form}">photo size reducer for online forms</a>.</p>
HTML],

    // Benefits grid. Icons are names from resources/views/components/ui/icon.blade.php.
    'benefits_heading' => 'Why use this passport photo tool?',
    'benefit_1_icon' => 'image',
    'benefit_1_title' => 'Crop to the right shape',
    'benefit_1_text' => ['type' => 'textarea', 'value' => 'Common passport shapes are ready, and you can type any other size.'],
    'benefit_2_icon' => 'eye',
    'benefit_2_title' => 'Frame your face',
    'benefit_2_text' => ['type' => 'textarea', 'value' => 'Zoom and position sliders with a live preview, before anything is saved.'],
    'benefit_3_icon' => 'target',
    'benefit_3_title' => 'Fit the KB limit',
    'benefit_3_text' => ['type' => 'textarea', 'value' => 'Combine the crop with a target file size for forms that cap uploads.'],
    'benefit_4_icon' => 'shield',
    'benefit_4_title' => 'Your photo stays private',
    'benefit_4_text' => ['type' => 'textarea', 'value' => 'Cropping and compression run in your browser; nothing is uploaded or stored.'],

    // FAQs.
    'faq_1_question' => 'Can I use this for my passport application?',
    'faq_1_answer' => ['type' => 'html', 'value' => '<p>Only if your country allows you to crop or resize your own digital photo. Some, such as Canada, require the original, unedited camera file for online applications. Check your government\'s official photo page first.</p>'],
    'faq_2_question' => 'What size is a 35 × 45 mm photo in pixels?',
    'faq_2_answer' => ['type' => 'html', 'value' => '<p>About 413 × 531 pixels at 300 pixels per inch. Online forms usually state their own pixel requirement; if they do, type those numbers instead of using a preset.</p>'],
    'faq_3_question' => 'What size is a 2 × 2 inch photo in pixels?',
    'faq_3_answer' => ['type' => 'html', 'value' => '<p>600 × 600 pixels at 300 pixels per inch. The presets offer 600 × 600 and a sharper 1200 × 1200.</p>'],
    'faq_4_question' => 'My form needs the photo between 50KB and 100KB. How do I do that?',
    'faq_4_answer' => ['type' => 'html', 'value' => '<p>Choose the shape, then select the <strong>100 KB</strong> target. The result lands just under 100 KB at the highest quality that fits. If it falls below 50 KB, raise the pixel size.</p>'],
    'faq_5_question' => 'Does this tool check that my photo will be accepted?',
    'faq_5_answer' => ['type' => 'html', 'value' => '<p>No. It sets the shape, pixel size and file size. Acceptance also depends on lighting, expression, background and head size, which only the issuing authority checks.</p>'],
];
