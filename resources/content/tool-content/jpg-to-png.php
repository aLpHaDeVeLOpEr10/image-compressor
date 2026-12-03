<?php

/*
| Default content for the JPG to PNG Converter tool. Every key can be edited in the admin; saved values win.
| Numbered keys (feature_1, how_to_step_1_title, benefit_1_title, faq_1_question, ...) form lists: add the next number
| to add an item, or clear the first part of an item to hide it.
*/

return [
    // Hero.
    'h1' => 'Convert JPG to PNG Online',
    'intro' => ['type' => 'textarea', 'value' => 'Turn a JPG or JPEG into a PNG file for editing, design tools or upload forms that ask for PNG. Keep it lossless at 100%, or lower the quality for a smaller palette PNG.'],

    // Summary box and its example figure (also the page's social share image unless one is uploaded).
    'summary' => ['type' => 'textarea', 'value' => 'Upload a JPG and download a PNG; 100% quality (lossless, every colour kept) is preselected. Expect a photo to get several times larger as PNG: PNG stores pixels exactly and JPG does not. For screenshots and logos saved as JPG, a quality below 100% gives a 256-colour PNG that can be smaller than the JPG.'],
    'figure_alt' => ['type' => 'textarea', 'value' => 'Bar chart comparing JPG, lossless PNG and WebP file sizes for a photo and for a screenshot of the same dimensions'],
    'figure_caption' => ['type' => 'textarea', 'value' => 'Photo: JPG 109 KB, PNG 316 KB, WebP 78.9 KB. Screenshot: JPG 69.0 KB, PNG 175 KB, WebP 38.6 KB. Lossless PNG is the largest format for both; its strength is exact pixels and editing, not file size.'],

    // Tool card text used in "All tools" grids.
    'card_description' => ['type' => 'textarea', 'value' => 'Convert JPG to a lossless PNG for editing, or a smaller palette PNG for graphics.'],

    // Structured data feature list.
    'feature_1' => 'Converts JPG and JPEG images up to {max_upload_mb} MB to PNG',
    'feature_2' => 'Lossless PNG at 100%, or a 16–256 colour palette PNG below',
    'feature_3' => 'Runs in your browser in modern browsers',
    'feature_4' => 'Before-and-after comparison with real file sizes',
    'feature_5' => 'No account or sign-up required',

    // Introduction section.
    'why_heading' => 'When converting JPG to PNG makes sense',
    'why_body' => ['type' => 'html', 'value' => <<<'HTML'
<p>PNG is lossless: once your image is a PNG, saving it again in an editor does not degrade it further, which repeated JPG saves do. That makes PNG a good working format for editing and design. Some upload forms and tools also simply require PNG.</p>
<p>Converting does not restore anything JPG compression already removed, and it changes the file size a lot. We converted three JPGs (saved at quality 90):</p>
<table>
    <thead>
        <tr><th>Image</th><th>JPG</th><th>PNG lossless (100%)</th><th>PNG 256 colours</th></tr>
    </thead>
    <tbody>
        <tr><td>Photo, 1600 × 1067</td><td>300 KB</td><td>1,767 KB (5.9×)</td><td>387 KB</td></tr>
        <tr><td>Screenshot, 1600 × 1000</td><td>124 KB</td><td>480 KB (3.9×)</td><td>77.1 KB (38% smaller)</td></tr>
        <tr><td>Logo, 800 × 800</td><td>41.8 KB</td><td>171 KB (4.1×)</td><td>37.1 KB (11% smaller)</td></tr>
    </tbody>
</table>
<p>For photos, a lossless PNG is several times bigger: fine for editing, poor for sharing. For screenshots, logos and graphics that were saved as JPG, a 256-colour PNG (quality 90% or so) can be <strong>smaller</strong> than the JPG and gets rid of the smudgy JPG look around text and edges.</p>
<p class="text-sm">Measured with the PicsCompressor server encoder (PHP GD). Your browser's PNG encoder may give somewhat different sizes; the result always shows the real numbers.</p>
HTML],

    // How-to steps.
    'how_to_heading' => 'How to convert JPG to PNG',
    'how_to_step_1_title' => 'Add your JPG',
    'how_to_step_1_text' => ['type' => 'textarea', 'value' => 'Drag and drop a .jpg or .jpeg file, or choose it from your device. PNG output is already selected.'],
    'how_to_step_2_title' => 'Lossless or palette',
    'how_to_step_2_text' => ['type' => 'textarea', 'value' => 'Keep 100% for a lossless PNG, or lower the quality for a smaller 256-colour PNG of a screenshot or logo.'],
    'how_to_step_3_title' => 'Download the PNG',
    'how_to_step_3_text' => ['type' => 'textarea', 'value' => 'Check the size and the comparison, then download your .png file.'],

    // Detailed guidance section.
    'details_heading' => 'Transparency, quality and alternatives',
    'details_body' => ['type' => 'html', 'value' => <<<'HTML'
<h3>Converting does not add transparency</h3>
<p>A JPG has no transparent areas, so the PNG will not have any either: a white background stays white. Removing a background needs a separate editing step.</p>

<h3>Converting does not improve quality</h3>
<p>Blur, blocks and colour smudges from JPG compression are copied exactly into the PNG. PNG only stops further losses from now on.</p>

<h3>Choose by what you will do next</h3>
<ul>
    <li><strong>Edit it further:</strong> lossless PNG at 100%.</li>
    <li><strong>Screenshot, chart or logo for the web:</strong> PNG at around 90% (256 colours), or try the <a href="{url:tools.compress-png}">PNG compressor</a> afterwards.</li>
    <li><strong>Photo to share or upload:</strong> keep it as JPG, or use the <a href="{url:tools.compress-jpeg}">JPEG compressor</a> or <a href="{url:tools.jpg-to-webp}">JPG to WebP converter</a> for a smaller file.</li>
</ul>
<p>Going the other way? The <a href="{url:tools.png-to-jpg}">PNG to JPG converter</a> makes photos saved as PNG much smaller.</p>
HTML],

    // Benefits grid. Icons are names from resources/views/components/ui/icon.blade.php.
    'benefits_heading' => 'Why use this JPG to PNG converter?',
    'benefit_1_icon' => 'layers',
    'benefit_1_title' => 'Lossless for editing',
    'benefit_1_text' => ['type' => 'textarea', 'value' => 'Save once as PNG and edit without further JPG losses.'],
    'benefit_2_icon' => 'minimize',
    'benefit_2_title' => 'Smaller graphics',
    'benefit_2_text' => ['type' => 'textarea', 'value' => 'A palette PNG can beat the JPG size for screenshots and logos.'],
    'benefit_3_icon' => 'eye',
    'benefit_3_title' => 'See the real size',
    'benefit_3_text' => ['type' => 'textarea', 'value' => 'Compare before and after and check the size before you download.'],
    'benefit_4_icon' => 'lock',
    'benefit_4_title' => 'Private',
    'benefit_4_text' => ['type' => 'textarea', 'value' => 'Conversion runs in your browser in modern browsers; nothing is stored.'],

    // FAQs.
    'faq_1_question' => 'Why is my PNG so much bigger than the JPG?',
    'faq_1_answer' => ['type' => 'html', 'value' => '<p>Lossless PNG stores every pixel exactly, while JPG throws away detail to stay small. In our test a 300 KB photo became 1.77 MB as a lossless PNG. Lower the quality for a palette PNG, or keep photos as JPG.</p>'],
    'faq_2_question' => 'Does converting JPG to PNG improve quality?',
    'faq_2_answer' => ['type' => 'html', 'value' => '<p>No. The PNG is an exact copy of the JPG as it is now, including any compression artifacts. It only prevents further losses when you edit and save again.</p>'],
    'faq_3_question' => 'Will the PNG have a transparent background?',
    'faq_3_answer' => ['type' => 'html', 'value' => '<p>No. JPG has no transparency, so the PNG keeps the same background colour. Removing a background needs an editing tool.</p>'],
    'faq_4_question' => 'What does the quality slider do for PNG?',
    'faq_4_answer' => ['type' => 'html', 'value' => '<p>At 100% the PNG is lossless. Below 100% the colours are reduced to a palette: about 256 colours at 90% and above, down to 16 at 10%. That is ideal for screenshots and logos, but causes banding in photos.</p>'],
    'faq_5_question' => 'Is my image uploaded?',
    'faq_5_answer' => ['type' => 'html', 'value' => '<p>In modern browsers, no: the PNG is created in your browser. Older browsers that cannot create the PNG fall back to our server, which processes the image in memory and does not store it.</p>'],
];
