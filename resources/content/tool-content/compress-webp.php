<?php

/*
| Default content for the WebP Compressor tool. Every key can be edited in the admin; saved values win.
| Numbered keys (feature_1, how_to_step_1_title, benefit_1_title, faq_1_question, ...) form lists: add the next number
| to add an item, or clear the first part of an item to hide it.
*/

return [
    // Hero.
    'h1' => 'Compress WebP Images Online',
    'intro' => ['type' => 'textarea', 'value' => 'Make WebP images even smaller for faster websites and quicker sharing. Lower the quality or set a target size, keep transparency, and download a lighter .webp file.'],

    // Summary box and its example figure (also the page's social share image unless one is uploaded).
    'summary' => ['type' => 'textarea', 'value' => 'Upload a WebP, start around 75–80% quality, compare and download. WebP is already efficient, so savings depend on how the file was saved: images exported at high quality shrink a lot, images already optimized by a website shrink little. Transparency is kept; animated WebP keeps only its first frame.'],
    'figure_alt' => ['type' => 'textarea', 'value' => 'Side-by-side enlarged crops of a JPG and a WebP of the same photo at almost the same file size'],
    'figure_caption' => ['type' => 'textarea', 'value' => 'At the same file size, WebP keeps more detail: JPG at quality 60 is 101 KB, while the same photo as WebP fits in 96.8 KB at quality 78. Crops enlarged 2×; measured with the PicsCompressor server encoders.'],

    // Tool card text used in "All tools" grids.
    'card_description' => ['type' => 'textarea', 'value' => 'Shrink WebP images further by quality or to a target size, keeping transparency.'],

    // Structured data feature list.
    'feature_1' => 'Compresses WebP images up to {max_upload_mb} MB',
    'feature_2' => 'Quality slider from 10% to 100%, or an approximate target file size',
    'feature_3' => 'Keeps transparency',
    'feature_4' => 'Encodes in your browser where supported, otherwise in memory on our server',
    'feature_5' => 'Before-and-after comparison with real file sizes',

    // Introduction section.
    'why_heading' => 'Why compress an image that is already WebP?',
    'why_body' => ['type' => 'html', 'value' => <<<'HTML'
<p>WebP is efficient, but only as efficient as the quality it was saved at. Design tools, screenshot apps and some cameras export WebP at 90–100% quality, which can make a WebP as large as the JPG it was meant to replace. Re-saving at a sensible quality usually brings it back to a fraction of the size.</p>
<p>WebP also packs more detail into each byte than JPG. In our test, a WebP at quality 78 matched the size of a JPG at quality 60 and looked noticeably cleaner, which is why it is the format most image CDNs and page-speed tools recommend for the web.</p>
<p>If you have a JPG or PNG rather than a WebP, use the <a href="{url:tools.jpg-to-webp}">JPG to WebP</a> or <a href="{url:tools.png-to-webp}">PNG to WebP</a> converter instead.</p>
HTML],

    // How-to steps.
    'how_to_heading' => 'How to compress a WebP',
    'how_to_step_1_title' => 'Add your WebP',
    'how_to_step_1_text' => ['type' => 'textarea', 'value' => 'Drag and drop the file, choose it from your device or paste it from the clipboard.'],
    'how_to_step_2_title' => 'Set the quality',
    'how_to_step_2_text' => ['type' => 'textarea', 'value' => 'Start at 75–80% for photos, or higher for images with text, then compare the result.'],
    'how_to_step_3_title' => 'Download the smaller WebP',
    'how_to_step_3_text' => ['type' => 'textarea', 'value' => 'Check the size saved, then download. The format stays WebP.'],

    // Detailed guidance section.
    'details_heading' => 'Getting the most from WebP',
    'details_body' => ['type' => 'html', 'value' => <<<'HTML'
<h3>Quality numbers are not comparable with JPG</h3>
<p>WebP quality 75 does not look the same as JPG quality 75. Judge by eye with the comparison slider and by the file size shown, not by the number. For most photos, 75–80% gives a clean result; for images with text or sharp edges, start higher.</p>

<h3>Resize before you squeeze</h3>
<p>The biggest saving for websites is serving an image at the size it is displayed. In our test, a WebP at quality 80 was 152 KB at 1920 pixels wide but only 43.6 KB at 960 pixels. If your page shows the image at 960 pixels, resizing first saves more than any quality setting.</p>

<h3>When WebP is not accepted</h3>
<p>All current major browsers display WebP, but some upload forms, print services and older programs still reject it. For those, use the <a href="{url:tools.webp-to-jpg}">WebP to JPG converter</a>.</p>

<h3>Where the compression runs</h3>
<p>WebP is encoded in your browser in current Chrome, Edge and Firefox. Browsers that cannot create WebP files send the image to our server, where it is compressed in memory and not stored.</p>
HTML],

    // Benefits grid. Icons are names from resources/views/components/ui/icon.blade.php.
    'benefits_heading' => 'Why use this WebP compressor?',
    'benefit_1_icon' => 'gauge',
    'benefit_1_title' => 'Faster pages',
    'benefit_1_text' => ['type' => 'textarea', 'value' => 'Smaller WebP images load faster and help Core Web Vitals such as LCP.'],
    'benefit_2_icon' => 'layers',
    'benefit_2_title' => 'Transparency kept',
    'benefit_2_text' => ['type' => 'textarea', 'value' => 'Transparent backgrounds stay transparent, unlike a conversion to JPG.'],
    'benefit_3_icon' => 'target',
    'benefit_3_title' => 'Target sizes',
    'benefit_3_text' => ['type' => 'textarea', 'value' => 'Set a limit such as 100 KB and the tool finds the best quality that fits.'],
    'benefit_4_icon' => 'shield',
    'benefit_4_title' => 'Not stored',
    'benefit_4_text' => ['type' => 'textarea', 'value' => 'Images are processed on your device or in server memory and never kept.'],

    // FAQs.
    'faq_1_question' => 'Can a WebP be compressed further?',
    'faq_1_answer' => ['type' => 'html', 'value' => '<p>Usually, yes, if it was saved at a high quality. A WebP that a website or CDN has already optimized may only shrink a little, and the tool will tell you if the result is not smaller.</p>'],
    'faq_2_question' => 'What quality should I use for WebP?',
    'faq_2_answer' => ['type' => 'html', 'value' => '<p>75–80% suits most photos on the web. Use 85–90% for images with fine text or sharp graphics, and check the comparison before downloading.</p>'],
    'faq_3_question' => 'Does compressing WebP keep transparency?',
    'faq_3_answer' => ['type' => 'html', 'value' => '<p>Yes. Transparent areas are kept when the output stays WebP.</p>'],
    'faq_4_question' => 'What happens to animated WebP files?',
    'faq_4_answer' => ['type' => 'html', 'value' => '<p>Only the first frame is kept, so the result is a still image. Keep your original if you need the animation.</p>'],
    'faq_5_question' => 'Is WebP better than JPG?',
    'faq_5_answer' => ['type' => 'html', 'value' => '<p>For websites, usually: WebP is often smaller at similar visual quality and supports transparency. JPG is still the safer choice for upload forms, printing and older software, because it is accepted everywhere.</p>'],
];
