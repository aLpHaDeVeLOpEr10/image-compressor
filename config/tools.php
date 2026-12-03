<?php

return [

    'content_path' => resource_path('content/tools'),

    /*
    | Default key/value page content editable in the admin: _shared.php for every tool page, _site.php for the
    | header and footer (edited on the primary tool), and <tool-key>.php for a tool's own content.
    */
    'content_defaults_path' => resource_path('content/tool-content'),

    /*
    | Where the content Blade views of tools live. Tools added in the admin get a starter view created here.
    */
    'content_views_path' => resource_path('views/tools/content'),

    /*
    | URL prefix for every tool page except the primary one, e.g. /tools/png-to-jpg.
    */
    'prefix' => 'tools',

    /*
    | The main tool, served on the homepage. It covers every compression mode:
    | JPG, PNG and WebP compression and target sizes.
    */
    'primary' => 'image-compressor',

    'pages' => [
        'image-compressor',
        'compress-jpeg',
        'compress-png',
        'compress-webp',
        'compress-image-to-20kb',
        'compress-image-to-50kb',
        'compress-image-to-100kb',
        'compress-image-to-200kb',
        'compress-image-to-500kb',
        'compress-image-to-1mb',
        'mb-to-kb',
        'compress-signature',
        'compress-photo-for-online-form',
        'resize-image',
        'resize-image-to-pixels',
        'passport-photo-size-reducer',
        'png-to-jpg',
        'jpg-to-webp',
        'png-to-webp',
        'webp-to-jpg',
        'avif-to-jpg',
        'jpg-to-png',
        'invisible-character',
    ],

    /*
    | Tool groups, in display order, used by the footer and llms.txt.
    */
    'categories' => [
        'general' => 'Image compressor',
        'compress' => 'Compress by format',
        'size' => 'Compress to a size',
        'forms' => 'Photos for forms',
        'edit' => 'Resize and crop',
        'convert' => 'Converters',
        'text' => 'Text tools',
    ],

    /*
    | Languages that child tools (translated versions of a tool) can use, as locale => label. Child tools are
    | served at /{locale}/{slug}, or /{locale} for a child of the primary tool. The site's own language is
    | config('site.locale').
    */
    'languages' => [
        'ar' => 'Arabic',
        'bn' => 'Bengali',
        'de' => 'German',
        'es' => 'Spanish',
        'fr' => 'French',
        'hi' => 'Hindi',
        'id' => 'Indonesian',
        'it' => 'Italian',
        'ja' => 'Japanese',
        'ko' => 'Korean',
        'nl' => 'Dutch',
        'pl' => 'Polish',
        'pt' => 'Portuguese',
        'br' => 'Portuguese (Brazil)',
        'ru' => 'Russian',
        'th' => 'Thai',
        'tr' => 'Turkish',
        'uk' => 'Ukrainian',
        'ur' => 'Urdu',
        'vi' => 'Vietnamese',
        'zh' => 'Chinese',
    ],

    /*
    | Language tags (BCP 47) for locales whose URL prefix is not a language code, used for hreflang and the page's
    | lang attribute. Locales not listed use their prefix as the tag.
    */
    'language_tags' => [
        'br' => 'pt-BR',
    ],

    /*
    | Open Graph locales for languages whose usual territory code differs from the language code. Other languages use
    | language_LANGUAGE (es → es_ES, pt → pt_PT); tags with a region use it (pt-BR → pt_BR).
    */
    'og_locales' => [
        'ar' => 'ar_AR',
        'bn' => 'bn_IN',
        'hi' => 'hi_IN',
        'ja' => 'ja_JP',
        'ko' => 'ko_KR',
        'uk' => 'uk_UA',
        'ur' => 'ur_PK',
        'vi' => 'vi_VN',
        'zh' => 'zh_CN',
    ],

    'navigation' => [
        'png-to-jpg' => 'PNG to JPG',
        'jpg-to-webp' => 'JPG to WebP',
        'png-to-webp' => 'PNG to WebP',
        'webp-to-jpg' => 'WebP to JPG',
        'invisible-character' => 'Invisible Character',
    ],

];
