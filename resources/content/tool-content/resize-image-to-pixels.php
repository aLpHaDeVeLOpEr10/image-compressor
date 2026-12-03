<?php

/*
| Default content for the Resize Image to Pixels tool. Every key can be edited in the admin; saved values win.
| Numbered keys (feature_1, how_to_step_1_title, benefit_1_title, faq_1_question, ...) form lists: add the next number
| to add an item, or clear the first part of an item to hide it.
*/

return [
    // Hero.
    'h1' => 'Resize an Image to Exact Pixel Dimensions',
    'intro' => ['type' => 'textarea', 'value' => 'Get an image to an exact size such as 1920 × 1080, 1080 × 1080 or 600 × 600. When the new size has a different shape, you choose which part of the photo stays in the frame. Nothing is ever stretched.'],

    // Summary box and its example figure (also the page's social share image unless one is uploaded).
    'summary' => ['type' => 'textarea', 'value' => 'Upload your image, pick a size or type the width and height, and select Compress Image. If the shape matches your photo it is simply scaled; if not (for example a landscape photo to 1080 × 1080), the photo is cropped to the new shape and you move the crop with the zoom and position sliders before downloading.'],
    'figure_alt' => ['type' => 'textarea', 'value' => 'Two crops of the same photo at the same file size: one kept at full resolution with low JPG quality, one resized first and saved at higher quality'],
    'figure_caption' => ['type' => 'textarea', 'value' => 'With the same 120 KB budget, a 2400 × 1600 photo needs JPG quality 31, while the same photo at 1200 × 800 fits at quality 87. Resizing to the size you actually need lets the image keep a much higher quality. Measured with the PicsCompressor server encoder.'],

    // Tool card text used in "All tools" grids.
    'card_description' => ['type' => 'textarea', 'value' => 'Resize to exact pixels like 1920 × 1080 or 1080 × 1080, cropping instead of stretching.'],

    // Structured data feature list.
    'feature_1' => 'Exact width and height in pixels, up to 10,000 per side',
    'feature_2' => 'Ready-made sizes: 1920 × 1080, 1280 × 720, 1080 × 1080, 800 × 600, 600 × 600, 300 × 300',
    'feature_3' => 'Crops to a new shape with zoom and position controls; never stretches',
    'feature_4' => 'Live preview of the crop before you download',
    'feature_5' => 'Runs in your browser; the image is not uploaded',

    // Introduction section.
    'why_heading' => 'Same size, different shape: crop, don\'t stretch',
    'why_body' => ['type' => 'html', 'value' => <<<'HTML'
<p>Every image has a shape, its <strong>aspect ratio</strong>. A typical phone photo is 4:3 (for example 4000 × 3000), a video frame is 16:9 (1920 × 1080) and a square post is 1:1 (1080 × 1080). Changing the size within the same shape is simple scaling. Changing the shape needs a decision: stretch the picture, add borders, or crop.</p>
<p>This tool crops. Stretching distorts faces and objects, and borders waste the frame. When you choose a size with a different shape, the largest area of your photo with that shape is selected, and you can zoom in and move it to keep the part that matters. The preview shows exactly what you will download.</p>
<table>
    <thead>
        <tr><th>Size</th><th>Shape</th><th>A 4000 × 3000 photo becomes</th></tr>
    </thead>
    <tbody>
        <tr><td>1920 × 1080</td><td>16:9</td><td>Scaled and cropped top and bottom</td></tr>
        <tr><td>1280 × 720</td><td>16:9</td><td>Scaled and cropped top and bottom</td></tr>
        <tr><td>1080 × 1080</td><td>1:1</td><td>Scaled and cropped left and right</td></tr>
        <tr><td>800 × 600</td><td>4:3</td><td>Scaled only, nothing cropped</td></tr>
        <tr><td>600 × 600 and 300 × 300</td><td>1:1</td><td>Scaled and cropped left and right</td></tr>
    </tbody>
</table>
HTML],

    // How-to steps.
    'how_to_heading' => 'How to resize an image to exact pixels',
    'how_to_step_1_title' => 'Add your image',
    'how_to_step_1_text' => ['type' => 'textarea', 'value' => 'Drop a JPG, PNG or WebP here, or choose one from your device.'],
    'how_to_step_2_title' => 'Pick or type the size',
    'how_to_step_2_text' => ['type' => 'textarea', 'value' => 'Choose a ready-made size or enter width and height. Untick "Keep the original proportions" to set both freely.'],
    'how_to_step_3_title' => 'Frame it and download',
    'how_to_step_3_text' => ['type' => 'textarea', 'value' => 'If the shape changed, use zoom and position to frame the crop, then select Compress Image and download.'],

    // Detailed guidance section.
    'details_heading' => 'Tips for exact-size images',
    'details_body' => ['type' => 'html', 'value' => <<<'HTML'
<h3>Check the size the destination asks for</h3>
<p>Platforms, templates and forms change their recommended sizes from time to time. Use the dimensions stated by the service you are uploading to; the sizes above are common standard resolutions, not any platform's official requirement.</p>

<h3>Avoid enlarging</h3>
<p>If your photo is smaller than the size you need, the tool will enlarge it, but it cannot add detail, so the result looks soft. Start from the largest original you have.</p>

<h3>Exact size and a file size limit</h3>
<p>Set the dimensions here and choose a <strong>Target size</strong> as well. The image is cropped and resized first, then the quality is lowered until it fits. For forms with a KB limit, see the <a href="{url:tools.compress-photo-for-online-form}">photo size reducer for online forms</a>.</p>

<h3>Just making it smaller?</h3>
<p>If you only want to scale a photo down by a percentage, the <a href="{url:tools.resize-image}">image resizer</a> keeps the shape for you.</p>
HTML],

    // Benefits grid. Icons are names from resources/views/components/ui/icon.blade.php.
    'benefits_heading' => 'Why use this pixel resizer?',
    'benefit_1_icon' => 'image',
    'benefit_1_title' => 'No stretched faces',
    'benefit_1_text' => ['type' => 'textarea', 'value' => 'A new shape is cropped, never squeezed or stretched.'],
    'benefit_2_icon' => 'eye',
    'benefit_2_title' => 'See the crop first',
    'benefit_2_text' => ['type' => 'textarea', 'value' => 'Zoom and move the frame with a live preview before you download.'],
    'benefit_3_icon' => 'sliders',
    'benefit_3_title' => 'Any exact size',
    'benefit_3_text' => ['type' => 'textarea', 'value' => 'Use a common size or type any width and height up to 10,000 pixels.'],
    'benefit_4_icon' => 'lock',
    'benefit_4_title' => 'Stays on your device',
    'benefit_4_text' => ['type' => 'textarea', 'value' => 'Cropping and resizing happen in your browser.'],

    // FAQs.
    'faq_1_question' => 'How do I resize an image to 1920 × 1080?',
    'faq_1_answer' => ['type' => 'html', 'value' => '<p>Upload it, choose <strong>1920 × 1080</strong> and adjust the crop if your photo is not 16:9. Then select <strong>Compress Image</strong> and download.</p>'],
    'faq_2_question' => 'How do I make a photo square, like 1080 × 1080?',
    'faq_2_answer' => ['type' => 'html', 'value' => '<p>Choose <strong>1080 × 1080</strong>. The square is cut from the centre of your photo; move it left or right with the position slider, or zoom in to frame a face or object.</p>'],
    'faq_3_question' => 'Will my image be stretched?',
    'faq_3_answer' => ['type' => 'html', 'value' => '<p>No. If the new size has a different shape, the photo is cropped to that shape instead. You decide which part stays.</p>'],
    'faq_4_question' => 'Can I resize to a size larger than my photo?',
    'faq_4_answer' => ['type' => 'html', 'value' => '<p>Yes, but enlarging cannot add detail, so the result will look softer than the original.</p>'],
    'faq_5_question' => 'Which formats can I resize?',
    'faq_5_answer' => ['type' => 'html', 'value' => '<p>JPG, PNG and WebP up to {max_upload_mb} MB. Keep the original format or convert to JPG or WebP at the same time.</p>'],
];
