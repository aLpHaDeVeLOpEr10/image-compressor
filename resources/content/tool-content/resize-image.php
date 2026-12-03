<?php

/*
| Default content for the Image Resizer tool. Every key can be edited in the admin; saved values win.
| Numbered keys (feature_1, how_to_step_1_title, benefit_1_title, faq_1_question, ...) form lists: add the next number
| to add an item, or clear the first part of an item to hide it.
*/

return [
    // Hero.
    'h1' => 'Resize an Image Online',
    'intro' => ['type' => 'textarea', 'value' => 'Make a photo smaller in pixels: choose 75%, 50%, 33% or 25%, or type a width or height. The proportions stay the same, and you can also set a quality or a target file size.'],

    // Summary box and its example figure (also the page's social share image unless one is uploaded).
    'summary' => ['type' => 'textarea', 'value' => 'Upload a JPG, PNG or WebP, pick a size (50% is preselected) or enter a width in pixels, and select Compress Image. Halving the width and height leaves a quarter of the pixels, so the file usually shrinks to around a quarter too. Resizing runs in your browser and the format stays the same unless you change it.'],
    'figure_alt' => ['type' => 'textarea', 'value' => 'The same photo saved as WebP at four widths, with file sizes growing from 15 KB at 480 pixels to 152 KB at 1920 pixels'],
    'figure_caption' => ['type' => 'textarea', 'value' => 'Pixel dimensions drive file size: at WebP quality 80 the same photo is 15.2 KB at 480 px wide, 43.6 KB at 960 px, 71.0 KB at 1440 px and 152 KB at 1920 px. Measured with the PicsCompressor server encoder.'],

    // Tool card text used in "All tools" grids.
    'card_description' => ['type' => 'textarea', 'value' => 'Make photos smaller in pixels by percentage or width, keeping proportions.'],

    // Structured data feature list.
    'feature_1' => 'Resize by 75%, 50%, 33% or 25%, or to any width or height',
    'feature_2' => 'Keeps the original proportions; never stretches the image',
    'feature_3' => 'Optional quality setting and target file size',
    'feature_4' => 'JPG, PNG and WebP up to {max_upload_mb} MB',
    'feature_5' => 'Runs in your browser; the image is not uploaded',

    // Introduction section.
    'why_heading' => 'Why resize before you share or upload',
    'why_body' => ['type' => 'html', 'value' => <<<'HTML'
<p>A phone photo is usually 4000 × 3000 pixels or more, far more than a screen, a web page or an email needs. Resizing removes pixels nobody will see, which makes the file much smaller <strong>without</strong> the blocky look you get from squeezing quality too hard.</p>
<p>We saved the same detailed test photo as a JPG at quality 80 in three sizes:</p>
<table>
    <thead>
        <tr><th>Size</th><th>Pixels</th><th>JPG at quality 80</th></tr>
    </thead>
    <tbody>
        <tr><td>100% (4000 × 3000)</td><td>12.0 MP</td><td>839 KB</td></tr>
        <tr><td>50% (2000 × 1500)</td><td>3.0 MP</td><td>225 KB, 73% smaller</td></tr>
        <tr><td>25% (1000 × 750)</td><td>0.75 MP</td><td>74.4 KB, 91% smaller</td></tr>
    </tbody>
</table>
<p>The quality setting was the same in every row: the savings come from the pixels alone. Combine resizing with a sensible quality and you get small files that still look sharp.</p>
<p class="text-sm">Measured with the PicsCompressor server encoder (PHP GD). Your browser may produce slightly different sizes; the result always shows the real numbers.</p>
HTML],

    // How-to steps.
    'how_to_heading' => 'How to resize an image',
    'how_to_step_1_title' => 'Add your image',
    'how_to_step_1_text' => ['type' => 'textarea', 'value' => 'Drop a JPG, PNG or WebP here, or choose one from your device.'],
    'how_to_step_2_title' => 'Choose the new size',
    'how_to_step_2_text' => ['type' => 'textarea', 'value' => 'Pick a percentage or type a width; the height follows automatically to keep the proportions.'],
    'how_to_step_3_title' => 'Resize and download',
    'how_to_step_3_text' => ['type' => 'textarea', 'value' => 'Select Compress Image, check the new dimensions and size, then download.'],

    // Detailed guidance section.
    'details_heading' => 'Choosing the right size',
    'details_body' => ['type' => 'html', 'value' => <<<'HTML'
<table>
    <thead>
        <tr><th>Where the image goes</th><th>A sensible width</th></tr>
    </thead>
    <tbody>
        <tr><td>Email and messaging</td><td>1600–2000 px on the long side</td></tr>
        <tr><td>Full-width image on a website</td><td>1600–2000 px; half-width images about half that</td></tr>
        <tr><td>Blog post or article body</td><td>About 1200 px</td></tr>
        <tr><td>Thumbnails and previews</td><td>300–600 px</td></tr>
    </tbody>
</table>
<p>These are rules of thumb for screens. For a specific platform or form, follow its own stated dimensions. For an exact size such as 1920 × 1080 or 1080 × 1080, use <a href="{url:tools.resize-image-to-pixels}">resize image to pixels</a>, which can also crop to a new shape.</p>

<h3>Making an image bigger</h3>
<p>You can enter a larger width, but enlarging cannot add detail that was never captured: the result looks softer, not sharper. Keep enlargement small, or start from a larger original.</p>

<h3>Resize plus a size limit</h3>
<p>If a form needs both a pixel size and a file size, set the dimensions here and choose a target size under <strong>Target size</strong>. The tool resizes first, then lowers the quality to fit; it shrinks the image further only if it still cannot reach the target.</p>
HTML],

    // Benefits grid. Icons are names from resources/views/components/ui/icon.blade.php.
    'benefits_heading' => 'Why use this image resizer?',
    'benefit_1_icon' => 'minimize',
    'benefit_1_title' => 'Smaller files, still sharp',
    'benefit_1_text' => ['type' => 'textarea', 'value' => 'Fewer pixels shrink the file without heavy compression artifacts.'],
    'benefit_2_icon' => 'sliders',
    'benefit_2_title' => 'Percent or pixels',
    'benefit_2_text' => ['type' => 'textarea', 'value' => 'One click for 50% or 25%, or type the exact width you need.'],
    'benefit_3_icon' => 'image',
    'benefit_3_title' => 'Never stretched',
    'benefit_3_text' => ['type' => 'textarea', 'value' => 'Proportions are kept unless you choose a new shape, which crops instead of distorting.'],
    'benefit_4_icon' => 'lock',
    'benefit_4_title' => 'Private',
    'benefit_4_text' => ['type' => 'textarea', 'value' => 'Images are resized in your browser and never stored.'],

    // FAQs.
    'faq_1_question' => 'How do I resize an image without losing quality?',
    'faq_1_answer' => ['type' => 'html', 'value' => '<p>Make it smaller rather than larger, keep the proportions, and use a high quality setting such as 90%. A smaller image viewed at its intended size looks just as sharp, because the removed pixels were finer than the screen could show.</p>'],
    'faq_2_question' => 'Does resizing reduce the file size?',
    'faq_2_answer' => ['type' => 'html', 'value' => '<p>Yes, roughly in proportion to the number of pixels. In our test, resizing a 4000 × 3000 photo to 50% cut the JPG from 839 KB to 225 KB at the same quality.</p>'],
    'faq_3_question' => 'Can I resize a PNG and keep transparency?',
    'faq_3_answer' => ['type' => 'html', 'value' => '<p>Yes. Keep the output as <strong>Same as original</strong> or choose WebP, and transparent areas stay transparent.</p>'],
    'faq_4_question' => 'How do I resize to an exact size like 1080 × 1080?',
    'faq_4_answer' => ['type' => 'html', 'value' => '<p>Untick <strong>Keep the original proportions</strong> and enter both numbers, or use <a href="{url:tools.resize-image-to-pixels}">resize image to pixels</a>, which has common sizes ready. When the shape changes, the image is cropped and you choose which part stays.</p>'],
    'faq_5_question' => 'Is there a size limit?',
    'faq_5_answer' => ['type' => 'html', 'value' => '<p>Files up to {max_upload_mb} MB, and new dimensions up to 10,000 pixels on each side, within the overall pixel limit your browser can handle.</p>'],
];
