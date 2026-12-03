<?php

/*
| Default content for the Image MB to KB Converter tool. Every key can be edited in the admin; saved values win.
| Numbered keys (feature_1, how_to_step_1_title, benefit_1_title, faq_1_question, ...) form lists: add the next number
| to add an item, or clear the first part of an item to hide it.
*/

return [
    // Hero.
    'h1' => 'Convert an Image from MB to KB',
    'intro' => ['type' => 'textarea', 'value' => 'Turn a photo of several megabytes into a file of a few hundred kilobytes or less. Set the KB size you need, compress, and download. A 100 KB target and JPG output are preselected.'],

    // Summary box and its example figure (also the page's social share image unless one is uploaded).
    'summary' => ['type' => 'textarea', 'value' => '1 MB is 1,024 KB, so a 3 MB phone photo is about 3,072 KB. To get it down to 100 KB or 200 KB, the photo has to shrink 15 to 30 times: upload it, choose a target size and select Compress Image. The tool lowers JPG quality first and reduces the pixel dimensions only when quality alone is not enough.'],
    'figure_alt' => ['type' => 'textarea', 'value' => 'The same photo saved as WebP at four widths, with file sizes growing from 15 KB at 480 pixels to 152 KB at 1920 pixels'],
    'figure_caption' => ['type' => 'textarea', 'value' => 'Pixel dimensions drive file size: at WebP quality 80 the same photo is 15.2 KB at 480 px wide, 43.6 KB at 960 px, 71.0 KB at 1440 px and 152 KB at 1920 px. Measured with the PicsCompressor server encoder.'],

    // Tool card text used in "All tools" grids.
    'card_description' => ['type' => 'textarea', 'value' => 'Reduce a photo from MB to KB and see which pixel sizes fit each KB limit.'],

    // Structured data feature list.
    'feature_1' => 'Reduces images from MB to any KB size from 5 KB',
    'feature_2' => 'Preset targets of 50, 100, 200 and 500 KB and 1 MB',
    'feature_3' => 'Shows the exact final size, dimensions and quality',
    'feature_4' => 'Accepts JPG, PNG and WebP up to {max_upload_mb} MB',
    'feature_5' => 'Runs in your browser; the image is not uploaded',

    // Introduction section.
    'why_heading' => 'How many KB are in a MB?',
    'why_body' => ['type' => 'html', 'value' => <<<'HTML'
<p>There are <strong>1,024 KB in 1 MB</strong> in the way Windows and this tool count. macOS, iPhones, storage makers and many websites count in thousands instead (1 MB = 1,000 KB), which is why the same file can show slightly different sizes and why a limit can behave differently from what you expect.</p>
<table>
    <thead>
        <tr><th>MB</th><th>KB (1,024 per MB)</th><th>KB (1,000 per MB)</th></tr>
    </thead>
    <tbody>
        <tr><td>0.05 MB</td><td>51 KB</td><td>50 KB</td></tr>
        <tr><td>0.1 MB</td><td>102 KB</td><td>100 KB</td></tr>
        <tr><td>0.5 MB</td><td>512 KB</td><td>500 KB</td></tr>
        <tr><td>1 MB</td><td>1,024 KB</td><td>1,000 KB</td></tr>
        <tr><td>2 MB</td><td>2,048 KB</td><td>2,000 KB</td></tr>
        <tr><td>5 MB</td><td>5,120 KB</td><td>5,000 KB</td></tr>
    </tbody>
</table>
<p>If a website rejects a file that is very close to its limit, it probably counts in thousands. Set a target a few percent lower, for example 95 KB for a 100 KB limit.</p>
HTML],

    // How-to steps.
    'how_to_heading' => 'How to reduce an image from MB to KB',
    'how_to_step_1_title' => 'Add your image',
    'how_to_step_1_text' => ['type' => 'textarea', 'value' => 'Drop a JPG, PNG or WebP of any size up to {max_upload_mb} MB.'],
    'how_to_step_2_title' => 'Choose the KB size',
    'how_to_step_2_text' => ['type' => 'textarea', 'value' => '100 KB is preselected. Choose another preset, or Custom size to enter any number of KB.'],
    'how_to_step_3_title' => 'Compress and download',
    'how_to_step_3_text' => ['type' => 'textarea', 'value' => 'Select Compress Image, check the size and dimensions shown, and download.'],

    // Measured results.
    'section_1_heading' => 'How many pixels fit in 50KB, 100KB or 200KB?',
    'section_1_body' => ['type' => 'html', 'value' => <<<'HTML'
<p>There is no fixed pixel size for a KB value, because detail matters as much as dimensions. As a measured guide, here is the same detailed 4:3 test photo saved as JPG:</p>
<table>
    <thead>
        <tr><th>Dimensions</th><th>Megapixels</th><th>JPG quality 80</th><th>JPG quality 60</th></tr>
    </thead>
    <tbody>
        <tr><td>600 × 450</td><td>0.3</td><td>32.7 KB</td><td>22.3 KB</td></tr>
        <tr><td>800 × 600</td><td>0.5</td><td>50.4 KB</td><td>34.3 KB</td></tr>
        <tr><td>1000 × 750</td><td>0.8</td><td>74.4 KB</td><td>50.0 KB</td></tr>
        <tr><td>1200 × 900</td><td>1.1</td><td>97.6 KB</td><td>65.2 KB</td></tr>
        <tr><td>1600 × 1200</td><td>1.9</td><td>153 KB</td><td>101 KB</td></tr>
        <tr><td>2000 × 1500</td><td>3.0</td><td>225 KB</td><td>147 KB</td></tr>
        <tr><td>3000 × 2250</td><td>6.8</td><td>447 KB</td><td>278 KB</td></tr>
        <tr><td>4000 × 3000</td><td>12.0</td><td>839 KB</td><td>475 KB</td></tr>
    </tbody>
</table>
<p>So, at a good quality, a <strong>100 KB photo is roughly 1200 × 900 pixels</strong>, a 50 KB photo about 800 × 600, and a 200 KB photo about 1600 × 1200. Portraits on plain backgrounds and document scans have less detail and fit larger dimensions; busy outdoor scenes fit smaller ones.</p>
<p class="text-sm">Measured with the PicsCompressor server encoder (PHP GD). Your browser may give slightly different sizes; the result screen always shows the real numbers for your image.</p>
HTML],

    // Detailed guidance section.
    'details_heading' => 'Choosing the right KB size',
    'details_body' => ['type' => 'html', 'value' => <<<'HTML'
<ul>
    <li><strong>Upload form with a limit:</strong> use the limit, or a few KB below it. Pages for common limits: <a href="{url:tools.compress-image-to-20kb}">20 KB</a>, <a href="{url:tools.compress-image-to-50kb}">50 KB</a>, <a href="{url:tools.compress-image-to-100kb}">100 KB</a>, <a href="{url:tools.compress-image-to-200kb}">200 KB</a>, <a href="{url:tools.compress-image-to-500kb}">500 KB</a> and <a href="{url:tools.compress-image-to-1mb}">1 MB</a>.</li>
    <li><strong>Email and messaging:</strong> 300–1,000 KB keeps photos sharp on any screen.</li>
    <li><strong>Websites:</strong> aim for under 200 KB per image, resized to the width it is displayed at; WebP output usually looks better than JPG at the same size.</li>
</ul>
<p>Going from MB to a small number of KB always discards detail. Keep your original file, and if the result looks blocky, crop or resize the photo before compressing so the budget is spent on the part you need.</p>
HTML],

    // Benefits grid. Icons are names from resources/views/components/ui/icon.blade.php.
    'benefits_heading' => 'Why use this MB to KB converter?',
    'benefit_1_icon' => 'target',
    'benefit_1_title' => 'Any KB size',
    'benefit_1_text' => ['type' => 'textarea', 'value' => 'Pick a preset or enter any target from 5 KB to 20 MB.'],
    'benefit_2_icon' => 'check-circle',
    'benefit_2_title' => 'Exact result shown',
    'benefit_2_text' => ['type' => 'textarea', 'value' => 'See the final size in KB, the dimensions and the quality used.'],
    'benefit_3_icon' => 'minimize',
    'benefit_3_title' => 'Big photos welcome',
    'benefit_3_text' => ['type' => 'textarea', 'value' => 'Upload phone and camera photos of several megabytes straight away.'],
    'benefit_4_icon' => 'lock',
    'benefit_4_title' => 'Nothing uploaded',
    'benefit_4_text' => ['type' => 'textarea', 'value' => 'JPG compression runs in your browser; the image never leaves your device.'],

    // FAQs.
    'faq_1_question' => 'How do I convert an image from MB to KB?',
    'faq_1_answer' => ['type' => 'html', 'value' => '<p>Upload the image here, choose the size you need under <strong>Target size</strong> (100 KB is preselected) and select <strong>Compress Image</strong>. The file is converted to a smaller JPG in KB, which you can download.</p>'],
    'faq_2_question' => 'Is 1 MB 1,000 KB or 1,024 KB?',
    'faq_2_answer' => ['type' => 'html', 'value' => '<p>Both are used. Windows and this tool use 1,024 KB per MB; macOS, iPhones and many websites use 1,000. The difference is about 2%, so stay a little under a limit to be safe.</p>'],
    'faq_3_question' => 'What is the pixel size of a 100KB photo?',
    'faq_3_answer' => ['type' => 'html', 'value' => '<p>It depends on detail, but in our measurements a detailed photo was 97.6 KB at 1200 × 900 pixels as a quality-80 JPG. Simpler photos, such as portraits on a plain background, fit larger dimensions.</p>'],
    'faq_4_question' => 'How do I reduce a 5MB photo to 100KB?',
    'faq_4_answer' => ['type' => 'html', 'value' => '<p>Upload it and keep the 100 KB target. A 5 MB photo is usually 12 megapixels or more, so the tool will lower the quality and then reduce the dimensions to reach 100 KB. Cropping first keeps more detail where it matters.</p>'],
    'faq_5_question' => 'Does reducing MB to KB lower the quality?',
    'faq_5_answer' => ['type' => 'html', 'value' => '<p>Yes, some detail is always lost when a file gets much smaller. The before-and-after comparison shows how much, so you can choose a larger target if the result is not good enough.</p>'],
];
