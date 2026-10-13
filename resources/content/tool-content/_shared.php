<?php

/*
| Default text shared by every tool page: page chrome, structured data and the widget frame. Text used only by one
| widget lives in _widget-{widget}.php, e.g. _widget-compressor.php, and is only added to tools that use that widget.
| A plain string is a "text" field; use ['type' => ..., 'value' => ...] for textarea or html fields.
| Values can use placeholders such as {max_upload_mb} and {url:pages.faq}; see App\Tools\ToolContent::resolve().
*/

return [
    // Highlights section below the tool: a title and short description per item.
    'hero_points_heading' => 'Simple, free and private',
    'hero_point_1' => 'Free to use',
    'hero_point_1_text' => ['type' => 'textarea', 'value' => 'Compress and convert as many images as you like, with no fees or watermarks.'],
    'hero_point_2' => 'No registration',
    'hero_point_2_text' => ['type' => 'textarea', 'value' => 'No account or email needed. Open the page and start right away.'],
    'hero_point_3' => 'JPG, PNG and WebP',
    'hero_point_3_text' => ['type' => 'textarea', 'value' => 'Works with the most common image formats and converts between them.'],
    'hero_point_4' => 'Up to {max_upload_mb} MB',
    'hero_point_4_text' => ['type' => 'textarea', 'value' => 'Upload large photos straight from your phone or camera.'],
    'language_switcher_label' => 'Language',
    'breadcrumb_home_label' => 'Home',

    // Summary box.
    'summary_label' => 'Short answer',
    'summary_updated_label' => 'Last updated',

    // FAQ and related tools sections.
    'faq_heading' => 'Frequently asked questions',
    'faq_description' => '',
    'faq_more_html' => ['type' => 'html', 'value' => 'More answers in our <a href="{url:pages.faq}" class="link">image compression FAQ</a>.'],
    'related_heading' => 'All tools',
    'related_description' => '',
    'tool_card_cta' => 'Open tool',

    // Structured data (WebApplication).
    'schema_subcategory' => 'Image compression',
    'schema_operating_system' => 'Any (runs in a web browser)',
    'schema_browser_requirements' => 'Requires JavaScript and a modern web browser.',

    // Widget frame and privacy note.
    'widget_aria_label' => 'Image compressor',
    'widget_noscript' => ['type' => 'textarea', 'value' => 'The image compressor needs JavaScript. Please enable JavaScript in your browser to compress images.'],
    'widget_privacy_note' => ['type' => 'textarea', 'value' => 'Your image is processed for compression and is not permanently stored. In modern browsers, compression runs on your device, so the image is not uploaded. Older browsers that cannot encode WebP or PNG fall back to our server, where the image is processed in memory and discarded as soon as the result is returned.'],
    'widget_privacy_link' => 'Privacy policy',
];
