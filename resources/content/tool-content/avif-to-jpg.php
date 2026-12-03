<?php

/*
| Default content for the AVIF to JPG Converter tool. Every key can be edited in the admin; saved values win.
| Numbered keys (feature_1, how_to_step_1_title, benefit_1_title, faq_1_question, ...) form lists: add the next number
| to add an item, or clear the first part of an item to hide it.
*/

return [
    // Hero.
    'h1' => 'Convert AVIF to JPG Online',
    'intro' => ['type' => 'textarea', 'value' => 'Turn AVIF images into JPG files that open in every app, editor, upload form and print service. Conversion runs in your browser, so the image is not uploaded.'],

    // Summary box and its example figure (also the page's social share image unless one is uploaded).
    'summary' => ['type' => 'textarea', 'value' => 'Upload an .avif file, keep the quality at about 90%, and download the .jpg. Expect the JPG to be larger than the AVIF: AVIF is one of the most efficient image formats, and JPG is not. You convert for compatibility, not to save space. If the JPG must stay under a limit, set a target size.'],
    'figure_alt' => ['type' => 'textarea', 'value' => 'Enlarged crops of the same photo as JPG, WebP and AVIF at almost the same file size'],
    'figure_caption' => ['type' => 'textarea', 'value' => 'At the same size of about 87 KB, the JPG needs quality 50, the WebP quality 76 and the AVIF quality 45; compare the crops to see the difference. Encoded with PHP GD (libjpeg, libwebp, libavif); quality scales differ between formats.'],

    // Tool card text used in "All tools" grids.
    'card_description' => ['type' => 'textarea', 'value' => 'Convert AVIF images to JPG for apps, forms and editors that do not open AVIF.'],

    // Structured data feature list.
    'feature_1' => 'Converts AVIF images up to {max_upload_mb} MB to JPG',
    'feature_2' => 'Decoding and JPG encoding run in your browser',
    'feature_3' => 'Quality slider or an approximate target file size',
    'feature_4' => 'Transparent areas are filled with white',
    'feature_5' => 'No account or sign-up required',

    // Introduction section.
    'why_heading' => 'Why convert AVIF to JPG?',
    'why_body' => ['type' => 'html', 'value' => <<<'HTML'
<p>AVIF is a modern format that many websites now serve because it is very small for its quality. When you save such an image, you may get an <code>.avif</code> file that your photo editor, office software, upload form or printing service refuses. JPG is accepted almost everywhere.</p>
<p>The trade-off is size. We converted three AVIF images (saved at AVIF quality 60) to JPG:</p>
<table>
    <thead>
        <tr><th>Image</th><th>AVIF</th><th>JPG 85</th><th>JPG 92</th></tr>
    </thead>
    <tbody>
        <tr><td>Photo, 1600 × 1067</td><td>124 KB</td><td>203 KB (1.6×)</td><td>303 KB (2.5×)</td></tr>
        <tr><td>Screenshot, 1600 × 1000</td><td>26.3 KB</td><td>89.1 KB (3.4×)</td><td>112 KB (4.3×)</td></tr>
        <tr><td>Logo, 800 × 800</td><td>8.3 KB</td><td>30.4 KB (3.7×)</td><td>38.2 KB (4.6×)</td></tr>
    </tbody>
</table>
<p>Photos grow least; screenshots and graphics grow most, because JPG handles flat colours and sharp edges poorly. Converting cannot add back detail AVIF compression removed, so a very high JPG quality only makes the file bigger.</p>
<p class="text-sm">Measured with the PicsCompressor server encoders (PHP GD). Your browser may produce slightly different sizes; the tool always shows the real numbers.</p>
HTML],

    // How-to steps.
    'how_to_heading' => 'How to convert AVIF to JPG',
    'how_to_step_1_title' => 'Add your AVIF file',
    'how_to_step_1_text' => ['type' => 'textarea', 'value' => 'Drag and drop an .avif file, or choose it from your device. JPG output is already selected.'],
    'how_to_step_2_title' => 'Set quality or a size limit',
    'how_to_step_2_text' => ['type' => 'textarea', 'value' => 'About 85–90% suits most images; use a target size if the JPG must stay under a limit.'],
    'how_to_step_3_title' => 'Download the JPG',
    'how_to_step_3_text' => ['type' => 'textarea', 'value' => 'Compare with the original, then download your .jpg file.'],

    // Detailed guidance section.
    'details_heading' => 'Browser support, transparency and alternatives',
    'details_body' => ['type' => 'html', 'value' => <<<'HTML'
<h3>Your browser does the decoding</h3>
<p>The AVIF file is opened by your browser's own image decoder, so this works in browsers that display AVIF, which includes current versions of Chrome, Edge, Firefox and Safari. If your browser cannot open the file, you will see an error; update the browser or try another one. The image is never sent to our server.</p>

<h3>Transparency becomes white</h3>
<p>AVIF can store transparency; JPG cannot. Transparent areas are filled with white. If you need to keep a transparent background, JPG is the wrong target.</p>

<h3>Is WebP an option?</h3>
<p>If the destination accepts WebP, it is usually a better choice than JPG: smaller files and transparency support. Many upload forms and older programs only take JPG, which is why this converter outputs JPG only.</p>

<p>Have a WebP instead? Use the <a href="{url:tools.webp-to-jpg}">WebP to JPG converter</a>. Need the JPG smaller afterwards? Use the <a href="{url:tools.compress-jpeg}">JPEG compressor</a>.</p>
HTML],

    // Benefits grid. Icons are names from resources/views/components/ui/icon.blade.php.
    'benefits_heading' => 'Why use this AVIF to JPG converter?',
    'benefit_1_icon' => 'check-circle',
    'benefit_1_title' => 'Opens everywhere',
    'benefit_1_text' => ['type' => 'textarea', 'value' => 'JPG works with editors, office apps, forms and printers that reject AVIF.'],
    'benefit_2_icon' => 'lock',
    'benefit_2_title' => 'Stays on your device',
    'benefit_2_text' => ['type' => 'textarea', 'value' => 'Decoding and encoding both happen in your browser.'],
    'benefit_3_icon' => 'target',
    'benefit_3_title' => 'Control the size',
    'benefit_3_text' => ['type' => 'textarea', 'value' => 'Set a target such as 200 KB if the JPG must fit a limit.'],
    'benefit_4_icon' => 'zap',
    'benefit_4_title' => 'No install',
    'benefit_4_text' => ['type' => 'textarea', 'value' => 'No plugins or software: open the page and convert.'],

    // FAQs.
    'faq_1_question' => 'Why is my JPG bigger than the AVIF?',
    'faq_1_answer' => ['type' => 'html', 'value' => '<p>AVIF compresses far more efficiently than JPG. In our tests the JPG was 1.6 to 4.6 times larger. Lower the quality or set a target size if the file needs to be smaller.</p>'],
    'faq_2_question' => 'Does converting AVIF to JPG lose quality?',
    'faq_2_answer' => ['type' => 'html', 'value' => '<p>A little, because JPG is lossy too. At 85–90% the difference is hard to see. Converting cannot restore detail that the AVIF compression already removed.</p>'],
    'faq_3_question' => 'Is my AVIF file uploaded?',
    'faq_3_answer' => ['type' => 'html', 'value' => '<p>No. Your browser decodes the AVIF and creates the JPG locally; nothing is sent to our server.</p>'],
    'faq_4_question' => 'Why can\'t I open my AVIF here?',
    'faq_4_answer' => ['type' => 'html', 'value' => '<p>The conversion relies on your browser\'s AVIF support. Update your browser, or try current Chrome, Edge, Firefox or Safari. Animated AVIF files keep only their first frame.</p>'],
    'faq_5_question' => 'Can I convert JPG to AVIF here?',
    'faq_5_answer' => ['type' => 'html', 'value' => '<p>Not yet. To make a JPG smaller for the web, convert it with the <a href="{url:tools.jpg-to-webp}">JPG to WebP converter</a>, which is widely supported.</p>'],
];
