<?php

return [

    'max_upload_mb' => (int) env('COMPRESSOR_MAX_UPLOAD_MB', 20),

    'max_pixels' => (int) env('COMPRESSOR_MAX_PIXELS', 50_000_000),

    'server_max_pixels' => (int) env('COMPRESSOR_SERVER_MAX_PIXELS', 25_000_000),

    'default_quality' => (int) env('COMPRESSOR_DEFAULT_QUALITY', 80),

    'min_quality' => 10,

    'max_quality' => 100,

    'rate_limit_per_minute' => (int) env('COMPRESSOR_RATE_LIMIT_PER_MINUTE', 30),

    'formats' => [
        'image/jpeg' => ['label' => 'JPEG', 'upload_label' => 'JPG, JPEG', 'extensions' => ['jpg', 'jpeg']],
        'image/png' => ['label' => 'PNG', 'upload_label' => 'PNG', 'extensions' => ['png']],
        'image/webp' => ['label' => 'WebP', 'upload_label' => 'WebP', 'extensions' => ['webp']],
        // Opt-in formats are accepted only on pages that list them in widget_options.input. They are decoded by the
        // browser and never sent to the server, so those pages must offer only browser-encoded output (JPG).
        'image/avif' => ['label' => 'AVIF', 'upload_label' => 'AVIF', 'extensions' => ['avif'], 'opt_in' => true],
    ],

    'output_formats' => [
        'original' => 'Same as original',
        'image/jpeg' => 'JPG',
        'image/webp' => 'WebP',
        'image/png' => 'PNG',
    ],

    /*
    | Output choices shown when a page does not set widget_options.outputs. PNG output for JPG/WebP input is only
    | offered on pages that ask for it, such as JPG to PNG.
    */
    'default_outputs' => ['original', 'image/jpeg', 'image/webp'],

    /*
    | Largest width or height the resize and crop controls accept.
    */
    'max_dimension' => 10000,

    /*
    | Most images that can be compressed together in one batch. Batches are processed one image at a time in the
    | browser and offered as individual downloads and one ZIP file. Pages with resize or crop controls do not batch.
    */
    'max_batch' => 20,

    'target_presets' => [
        50 => '50 KB',
        100 => '100 KB',
        200 => '200 KB',
        500 => '500 KB',
        1024 => '1 MB',
    ],

    'max_custom_target_kb' => 20480,

];
