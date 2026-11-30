<?php

/*
| Default content for the JPEG Compressor tool. Every key can be edited in the admin; saved values win.
| Numbered keys (feature_1, how_to_step_1_title, benefit_1_title, faq_1_question, ...) form lists: add the next number
| to add an item, or clear the first part of an item to hide it.
*/

return [
    // Hero.
    'h1' => 'Compress JPEG Images Online',
    'intro' => ['type' => 'textarea', 'value' => 'Reduce the file size of JPG and JPEG photos without changing the format. Choose a quality or a target size, compare the result with your original and download a smaller .jpg file.'],

    // Summary box and its example figure (also the page's social share image unless one is uploaded).
    'summary' => ['type' => 'textarea', 'value' => 'Upload a JPG or JPEG, start at about 80% quality, check the before-and-after comparison and download. Most phone photos shrink by well over half with no visible difference at normal viewing size. JPG compression always runs in your browser, so the photo is not uploaded.'],
    'figure_alt' => ['type' => 'textarea', 'value' => 'Four enlarged crops of the same photo saved as JPG at quality 90, 70, 40 and 15, with blocking and colour smearing visible at low quality'],
    'figure_caption' => ['type' => 'textarea', 'value' => 'Whole-image JPG sizes: quality 90 = 277 KB, 70 = 126 KB, 40 = 74.4 KB, 15 = 38.2 KB. Going from 90 to 70 more than halves the file; below about 40, blocks and colour smearing become obvious. Measured with the PicsCompressor server encoder; enlarged 2× so artifacts are visible.'],

    // Tool card text used in "All tools" grids.
    'card_description' => ['type' => 'textarea', 'value' => 'Shrink JPG and JPEG photos by quality or to a target size, in your browser.'],

    // Structured data feature list.
    'feature_1' => 'Compresses JPG and JPEG images up to {max_upload_mb} MB',
    'feature_2' => 'Quality slider from 10% to 100%, or an approximate target file size',
    'feature_3' => 'Runs in your browser; the photo is not uploaded',
    'feature_4' => 'Removes EXIF metadata such as GPS location',
    'feature_5' => 'Before-and-after comparison with real file sizes',

    // Introduction section.
    'why_heading' => 'Why JPEG photos are so easy to shrink',
    'why_body' => ['type' => 'html', 'value' => <<<'HTML'
<p>Phones and cameras save JPEGs at a very high quality setting, often 90–95, so the picture survives later editing. That headroom is mostly invisible on a screen, and it is expensive: in our test photo, going from quality 90 to quality 70 cut the file from 277 KB to 126 KB, more than half, while the difference was hard to spot at normal size.</p>
<p>JPEG compression works by dividing the image into 8 × 8 pixel blocks and rounding away fine detail inside each block. The quality setting controls how much is rounded away. Moderate settings remove detail your eye does not notice; very low settings remove so much that the blocks themselves become visible.</p>
<p>This page keeps your photo as a JPG. If you need a different format, the <a href="{url:tools.jpg-to-webp}">JPG to WebP converter</a> usually gives an even smaller file for websites, and the <a href="{url:home}">image compressor</a> handles PNG and WebP too.</p>
HTML],

    // How-to steps.
    'how_to_heading' => 'How to compress a JPEG',
    'how_to_step_1_title' => 'Add your JPG or JPEG',
    'how_to_step_1_text' => ['type' => 'textarea', 'value' => 'Drag and drop the photo, choose it from your device or paste it from the clipboard.'],
    'how_to_step_2_title' => 'Pick a quality or a size',
    'how_to_step_2_text' => ['type' => 'textarea', 'value' => 'Keep about 80% for sharing and websites, or choose a target size such as 200 KB when a form sets a limit.'],
    'how_to_step_3_title' => 'Compare and download',
    'how_to_step_3_text' => ['type' => 'textarea', 'value' => 'Drag the slider over faces, sky and fine texture, then download the compressed JPG.'],

    // Detailed guidance section.
    'details_heading' => 'Choosing the right JPEG quality',
    'details_body' => ['type' => 'html', 'value' => <<<'HTML'
<table>
    <thead>
        <tr><th>Quality</th><th>Good for</th><th>What to look for</th></tr>
    </thead>
    <tbody>
        <tr><td>85–90%</td><td>Prints, portfolios, photos you will crop later</td><td>Almost no visible change; savings are smaller.</td></tr>
        <tr><td>75–85%</td><td>Websites, social media, messaging, email</td><td>The best balance for most photos.</td></tr>
        <tr><td>55–70%</td><td>Thumbnails, previews, strict size limits</td><td>Check skies and skin for blotches.</td></tr>
        <tr><td>Below 50%</td><td>Only when a tiny file matters more than looks</td><td>Visible 8 × 8 blocks and colour smearing.</td></tr>
    </tbody>
</table>

<h3>Photos with text, logos or sharp lines</h3>
<p>JPEG is built for smooth photographic detail. Screenshots, scanned text and logos show faint halos around edges at settings that look fine on a landscape photo. Start around 90% for these, or keep them as PNG with the <a href="{url:tools.compress-png}">PNG compressor</a>.</p>

<h3>Always compress from the original</h3>
<p>Every JPEG save throws away a little more detail, and the losses add up. If you need several versions, for example one for the web and one for email, make each one from the original photo rather than from an already compressed copy.</p>

<h3>When a smaller file still is not small enough</h3>
<p>A 12-megapixel photo is 4000 × 3000 pixels, far more than most screens show. If quality alone cannot reach your size, the target size option reduces the dimensions too. For very small limits, see <a href="{url:tools.compress-image-to-100kb}">compress to 100KB</a> or <a href="{url:tools.compress-image-to-50kb}">compress to 50KB</a>.</p>
HTML],

    // Benefits grid. Icons are names from resources/views/components/ui/icon.blade.php.
    'benefits_heading' => 'Why use this JPEG compressor?',
    'benefit_1_icon' => 'lock',
    'benefit_1_title' => 'Stays on your device',
    'benefit_1_text' => ['type' => 'textarea', 'value' => 'JPG compression runs in your browser, so the photo never leaves your device.'],
    'benefit_2_icon' => 'sliders',
    'benefit_2_title' => 'Quality you control',
    'benefit_2_text' => ['type' => 'textarea', 'value' => 'Set any quality from 10% to 100% and see the real file size before downloading.'],
    'benefit_3_icon' => 'eye-off',
    'benefit_3_title' => 'Location data removed',
    'benefit_3_text' => ['type' => 'textarea', 'value' => 'Re-encoding strips EXIF metadata such as GPS coordinates and camera details.'],
    'benefit_4_icon' => 'target',
    'benefit_4_title' => 'Hit an exact limit',
    'benefit_4_text' => ['type' => 'textarea', 'value' => 'Choose a target such as 100 KB and the tool finds the best quality that fits.'],

    // FAQs.
    'faq_1_question' => 'Is JPG the same as JPEG?',
    'faq_1_answer' => ['type' => 'html', 'value' => '<p>Yes. .jpg and .jpeg are two extensions for the same format. This compressor accepts both and keeps the format as JPG.</p>'],
    'faq_2_question' => 'What JPEG quality should I use?',
    'faq_2_answer' => ['type' => 'html', 'value' => '<p>About 80% is a good default for photos on websites, social media and email. Use 85–90% for prints or photos you may edit again, and drop to 60–70% only for thumbnails or strict size limits.</p>'],
    'faq_3_question' => 'Can I compress a JPEG without losing quality?',
    'faq_3_answer' => ['type' => 'html', 'value' => '<p>Any JPEG re-save is lossy, but at 85–90% the loss is usually invisible, and phone photos often still shrink by a third or more because they were saved at a very high setting. Removing metadata also saves a little without touching the pixels.</p>'],
    'faq_4_question' => 'Why did my JPEG barely get smaller?',
    'faq_4_answer' => ['type' => 'html', 'value' => '<p>The photo was probably already compressed, for example by a messaging app or website. Lowering the quality further brings little gain and more visible artifacts. Try a target size, which can also reduce the dimensions, or convert to WebP.</p>'],
    'faq_5_question' => 'Is my photo uploaded when I compress a JPEG?',
    'faq_5_answer' => ['type' => 'html', 'value' => '<p>No. JPG output is always encoded in your browser, so the photo stays on your device.</p>'],
];
