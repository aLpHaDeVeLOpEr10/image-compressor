<?php

/*
| Default content for the Signature Compressor tool. Every key can be edited in the admin; saved values win.
| Numbered keys (feature_1, how_to_step_1_title, benefit_1_title, faq_1_question, ...) form lists: add the next number
| to add an item, or clear the first part of an item to hide it.
*/

return [
    // Hero.
    'h1' => 'Compress a Signature for Online Forms',
    'intro' => ['type' => 'textarea', 'value' => 'Make a scanned or photographed signature small enough for an application form, usually 10KB, 20KB or 50KB, while keeping the pen strokes clear. A 20 KB target and JPG output are preselected.'],

    // Summary box and its example figure (also the page's social share image unless one is uploaded).
    'summary' => ['type' => 'textarea', 'value' => 'Crop the signature tightly, upload it and select Compress Image. A 1500 × 600 signature fits in 20 KB at full size, but 10 KB forces a very low quality, so for a 10 KB limit resize the signature to about 500 pixels wide first: it then fits at a high quality with sharp strokes.'],
    'figure_alt' => ['type' => 'textarea', 'value' => 'A handwritten signature scan compressed to under 20 KB as a JPG, with the pen strokes still sharp'],
    'figure_caption' => ['type' => 'textarea', 'value' => 'A 1500 × 600 signature scan (159 KB) compressed with a 20 KB target: 19.9 KB at full size, JPG quality 39. Measured with the PicsCompressor server compressor, which uses the same quality-then-resize approach as the in-browser tool.'],

    // Tool card text used in "All tools" grids.
    'card_description' => ['type' => 'textarea', 'value' => 'Get a scanned signature down to 10KB, 20KB or 50KB with sharp strokes.'],

    // Structured data feature list.
    'feature_1' => 'Preset 20 KB target with JPG output; any target from 5 KB',
    'feature_2' => 'Lowers quality first, resizes only if needed',
    'feature_3' => 'Shows the exact final size, dimensions and quality',
    'feature_4' => 'Works with scans and phone photos in JPG, PNG or WebP',
    'feature_5' => 'Runs in your browser; the signature is not uploaded',

    // Introduction section.
    'why_heading' => 'Why signature limits are so small, and how to meet them',
    'why_body' => ['type' => 'html', 'value' => <<<'HTML'
<p>Online application forms for jobs, exams, admissions and government services often ask for a signature image of 10–50 KB, sometimes with a minimum size as well. A signature is mostly empty paper with a few dark strokes, so it compresses very well, but only if the image is prepared properly. Shadows, grey paper and a lot of empty margin all cost bytes.</p>
<p>We measured the same 1500 × 600 signature scan at four limits:</p>
<table>
    <thead>
        <tr><th>Target</th><th>Result</th><th>Dimensions</th><th>JPG quality</th></tr>
    </thead>
    <tbody>
        <tr><td>50 KB</td><td>42.7 KB</td><td>1500 × 600 (kept)</td><td>80 (maximum used)</td></tr>
        <tr><td>30 KB</td><td>29.4 KB</td><td>1500 × 600 (kept)</td><td>68</td></tr>
        <tr><td>20 KB</td><td>19.9 KB</td><td>1500 × 600 (kept)</td><td>39</td></tr>
        <tr><td>10 KB</td><td>9.9 KB</td><td>1301 × 520 (resized)</td><td>12</td></tr>
    </tbody>
</table>
<p>At 10 KB the tool had to drop to quality 12 and shrink the image, which leaves blocky edges. The same signature resized to <strong>500 × 200 pixels</strong> was about 10 KB at quality 90 with clean strokes. For very small limits, smaller dimensions beat lower quality.</p>
<p class="text-sm">Measured with the PicsCompressor server compressor (PHP GD); the in-browser tool uses the same approach, and every result shows the real numbers for your own signature.</p>
HTML],

    // How-to steps.
    'how_to_heading' => 'How to compress a signature',
    'how_to_step_1_title' => 'Sign, scan and crop',
    'how_to_step_1_text' => ['type' => 'textarea', 'value' => 'Sign in dark ink on white paper, scan or photograph it in even light, and crop tightly around the signature.'],
    'how_to_step_2_title' => 'Set the form\'s limit',
    'how_to_step_2_text' => ['type' => 'textarea', 'value' => '20 KB is preselected. For 10 KB or 50 KB, choose Custom size or a preset, then select Compress Image.'],
    'how_to_step_3_title' => 'Check the strokes and download',
    'how_to_step_3_text' => ['type' => 'textarea', 'value' => 'Zoom in on thin lines and the ends of strokes. If they look blocky, resize smaller and try again.'],

    // Detailed guidance section.
    'details_heading' => 'Getting a clean signature image',
    'details_body' => ['type' => 'html', 'value' => <<<'HTML'
<h3>Before you compress</h3>
<ul>
    <li><strong>Use a black or dark blue pen</strong> on plain white paper. Light or thin pens disappear at low quality.</li>
    <li><strong>Light it evenly.</strong> If you use your phone, photograph in daylight without your shadow over the page, and hold the phone straight above it.</li>
    <li><strong>Crop to the signature</strong> with a small margin, keeping the wide shape most signature boxes expect.</li>
    <li><strong>Match the requested pixel size</strong> if the form gives one, such as 140 × 60 or 300 × 80. A signature at that size fits small limits easily.</li>
</ul>

<h3>Forms with a minimum size</h3>
<p>Some portals ask for a range, such as 10–20 KB. If the result falls below the minimum, raise the quality slider or choose a slightly higher custom target. The result screen always shows the exact size.</p>

<h3>"File too large" just under the limit?</h3>
<p>This tool counts 1 KB as 1,024 bytes; some portals count 1,000. For a 20 KB limit, a custom target of 19 KB is safe on both.</p>

<p>Also need a photo for the same form? Use the <a href="{url:tools.compress-photo-for-online-form}">photo size reducer for online forms</a>.</p>
HTML],

    // Benefits grid. Icons are names from resources/views/components/ui/icon.blade.php.
    'benefits_heading' => 'Why use this signature compressor?',
    'benefit_1_icon' => 'pencil',
    'benefit_1_title' => 'Sharp strokes',
    'benefit_1_text' => ['type' => 'textarea', 'value' => 'Quality is lowered before size, so pen strokes stay as clear as the limit allows.'],
    'benefit_2_icon' => 'target',
    'benefit_2_title' => 'Any limit',
    'benefit_2_text' => ['type' => 'textarea', 'value' => '20 KB is preset; enter 10, 15, 30 or any other value from 5 KB.'],
    'benefit_3_icon' => 'smartphone',
    'benefit_3_title' => 'Phone photos work',
    'benefit_3_text' => ['type' => 'textarea', 'value' => 'No scanner needed: photograph the signature and compress it on your phone.'],
    'benefit_4_icon' => 'lock',
    'benefit_4_title' => 'Stays private',
    'benefit_4_text' => ['type' => 'textarea', 'value' => 'Your signature is compressed in your browser and never uploaded or stored.'],

    // FAQs.
    'faq_1_question' => 'How do I reduce my signature to 10KB?',
    'faq_1_answer' => ['type' => 'html', 'value' => '<p>Crop the signature tightly and, if you can, resize it to about 500 pixels wide. Then choose <strong>Custom size</strong>, enter 10 and select <strong>Compress Image</strong>. In our test a 500 × 200 signature fitted 10 KB at high quality.</p>'],
    'faq_2_question' => 'Can I compress a signature photo taken with my phone?',
    'faq_2_answer' => ['type' => 'html', 'value' => '<p>Yes. Take the photo in even daylight, crop it to the signature in your phone\'s editor, then compress it here. Grey paper and shadows make the file bigger, so good lighting helps.</p>'],
    'faq_3_question' => 'Should a signature be JPG or PNG?',
    'faq_3_answer' => ['type' => 'html', 'value' => '<p>Use whatever the form asks for. Most accept JPG, which reaches small sizes most easily and is preselected here. If the form requires PNG, upload a PNG and choose <strong>Same as original</strong>.</p>'],
    'faq_4_question' => 'What size should a signature image be?',
    'faq_4_answer' => ['type' => 'html', 'value' => '<p>Follow the form\'s instructions for file size and pixel dimensions. If none are given, a signature around 500–600 pixels wide is clear on screen and small enough for most limits.</p>'],
    'faq_5_question' => 'Is my signature uploaded to your server?',
    'faq_5_answer' => ['type' => 'html', 'value' => '<p>No. JPG compression runs entirely in your browser, so the image stays on your device and nothing is stored.</p>'],
];
