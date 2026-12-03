@php
    $brand = config('site.brand');
    $company = \App\Support\SiteIdentity::value('company_name') === config('site.brand') ? null : \App\Support\SiteIdentity::value('company_name');
    $country = \App\Support\SiteIdentity::value('country');
    $foundingYear = \App\Support\SiteIdentity::value('founding_year');
    $address = \App\Support\SiteIdentity::value('address');
    $team = array_values(array_filter(config('site.team', []), fn (array $person) => trim($person['name'] ?? '') !== ''));
    $primary = app(\App\Tools\ToolRegistry::class)->primary();
@endphp

<x-layouts.app :seo="$seo">
    <x-ui.page-header
        title="About {{ $brand }}"
        description="A free, privacy-conscious image compressor, and the people and principles behind it."
        :breadcrumbs="$seo->breadcrumbs"
    />

    <x-ui.container class="py-12 sm:py-16">
        <div class="prose-content max-w-3xl">
            <x-content.summary title="{{ $brand }} in brief">
                {{ $brand }} is a free online image compressor for JPG, PNG and WebP files{{ $company ? ', operated by '.$company : '' }}{{ $country ? ' in '.$country : '' }}. It reduces file size, hits approximate target sizes from a few kilobytes to several megabytes, converts between formats, and runs the compression in your browser wherever possible.
            </x-content.summary>

            <h2 id="who-we-are">Who runs {{ $brand }}</h2>
            <p>
                {{ $brand }} is {{ $company ? 'operated by '.$company : 'an independent website' }}{{ $country ? ', based in '.$country : '' }}{{ $foundingYear ? ', and has been available since '.$foundingYear : '' }}.
                We build and maintain the compressor, write the help content on this site and answer messages sent through our <a href="{{ route('pages.contact') }}">contact page</a>.
            </p>
            @if ($address)
                <p>Postal address: {{ $address }}.</p>
            @endif
            <p>The site has no user accounts, no paid tier and no advertising. We do not sell or share personal information, as described in our <a href="{{ route('pages.privacy-policy') }}">privacy policy</a>.</p>

            @if ($team)
                <h2 id="team">The people behind {{ $brand }}</h2>
                <ul class="not-prose mt-6 grid gap-6 sm:grid-cols-2">
                    @foreach ($team as $person)
                        <li class="flex gap-4 rounded-xl border border-line bg-surface p-5">
                            @if (! empty($person['photo']))
                                <img src="{{ asset($person['photo']) }}" alt="{{ $person['name'] }}" width="80" height="80" loading="lazy" class="size-20 shrink-0 rounded-full object-cover">
                            @endif
                            <div>
                                <p class="font-semibold text-ink">{{ $person['name'] }}</p>
                                @if (! empty($person['role']))
                                    <p class="text-sm text-muted">{{ $person['role'] }}</p>
                                @endif
                                @if (! empty($person['bio']))
                                    <p class="mt-2 text-sm text-body">{{ $person['bio'] }}</p>
                                @endif
                                @if (! empty($person['links']))
                                    <p class="mt-2 flex flex-wrap gap-x-3 text-sm">
                                        @foreach ($person['links'] as $label => $url)
                                            <a href="{{ $url }}" class="link" rel="me noopener" target="_blank">{{ $label }}</a>
                                        @endforeach
                                    </p>
                                @endif
                            </div>
                        </li>
                    @endforeach
                </ul>
            @endif

            <h2 id="what-we-do">What the tools do</h2>
            <p>The <a href="{{ $primary->url() }}">image compressor</a> reduces the file size of JPG, PNG and WebP images so they load faster, fit upload limits and are easier to share. You choose a quality level or an approximate target size, keep the format or convert it, compare the result with your original and download it, without an account or software to install.</p>
            <p>The same engine powers pages set up for a single job. By format: the <a href="{{ route('tools.compress-jpeg') }}">JPEG</a>, <a href="{{ route('tools.compress-png') }}">PNG</a> and <a href="{{ route('tools.compress-webp') }}">WebP</a> compressors. By file size: compress to <a href="{{ route('tools.compress-image-to-20kb') }}">20KB</a>, <a href="{{ route('tools.compress-image-to-50kb') }}">50KB</a>, <a href="{{ route('tools.compress-image-to-100kb') }}">100KB</a>, <a href="{{ route('tools.compress-image-to-200kb') }}">200KB</a>, <a href="{{ route('tools.compress-image-to-500kb') }}">500KB</a> or <a href="{{ route('tools.compress-image-to-1mb') }}">1MB</a>. And converters with the output format pre-selected: <a href="{{ route('tools.png-to-jpg') }}">PNG to JPG</a>, <a href="{{ route('tools.jpg-to-webp') }}">JPG to WebP</a>, <a href="{{ route('tools.png-to-webp') }}">PNG to WebP</a> and <a href="{{ route('tools.webp-to-jpg') }}">WebP to JPG</a>.</p>

            <h2 id="how-it-works">How the compressor works</h2>
            <p>We keep images on your device wherever the browser can do the work:</p>
            <ul>
                <li><strong>JPG output</strong> is always encoded by your browser's built-in JPEG encoder. Transparent areas are filled with white, because JPG has no transparency.</li>
                <li><strong>WebP output</strong> is encoded by your browser when it supports WebP encoding, which current versions of Chrome, Edge and Firefox do.</li>
                <li><strong>PNG output</strong> below 100% quality uses our own in-browser encoder: it reduces the image to an indexed palette of 16 to 256 colours (median-cut quantization refined with k-means), keeps full and partial transparency, and writes a compact PNG. At 100% the PNG is saved losslessly.</li>
                <li><strong>Server fallback:</strong> only when a browser cannot produce WebP or PNG is the image sent over HTTPS to our server. It is processed in memory with the PHP GD library, returned immediately and never written to disk or a database.</li>
            </ul>
            <p><strong>Target sizes.</strong> When you set a target, the tool first tries your chosen quality. If the file is too large, it searches for the highest quality that fits. If even the lowest quality is too large, it reduces the width and height step by step until the image fits or reaches a practical minimum. Results are approximate, and the result screen always says whether the target was reached and whether the dimensions changed. We count 1 KB as 1,024 bytes.</p>
            <p><strong>Metadata.</strong> Because images are re-encoded, embedded EXIF data such as camera details and GPS location is not carried into the compressed file.</p>
            <p><strong>Limits.</strong> Files up to {{ config('compressor.max_upload_mb') }} MB each and up to {{ config('compressor.max_batch') }} images per batch, with a ZIP download, up to {{ number_format(config('compressor.max_pixels') / 1_000_000) }} megapixels in the browser or {{ number_format(config('compressor.server_max_pixels') / 1_000_000) }} megapixels on the server. AVIF files can be converted to JPG on the <a href="{{ route('tools.avif-to-jpg') }}">AVIF to JPG</a> page; HEIC and GIF files are not supported yet.</p>

            <h2 id="how-we-test">How we test results</h2>
            <p>The compression service has an automated test suite. It checks that PNG, JPG and WebP outputs are valid images, that target sizes are met by lowering quality or dimensions, that transparent PNGs keep their transparency, that oversized or disguised non-image files are rejected, and that nothing is written to storage.</p>
            <p>The example images on our tool pages are generated from test images with the same quality-then-resize approach as the tool. The file sizes, dimensions and quality levels in their captions are measured values, not estimates. Browser encoders can produce slightly different sizes from our server encoder, which is why every result in the tool shows the real numbers for your own image.</p>

            <h2 id="help">Help and FAQ</h2>
            <p>Our tool pages and <a href="{{ route('pages.faq') }}">FAQ</a> explain image formats and compression in plain language. How we research, check and update them is described in our <a href="{{ route('pages.editorial') }}">editorial policy</a>.</p>

            <h2 id="contact">Get in touch</h2>
            <p>Found a problem, a mistake on a page or have a suggestion? Please tell us on our <a href="{{ route('pages.contact') }}">contact page</a>. Reports that include the image format, approximate file size, browser and device help us reproduce issues quickly.</p>
        </div>
    </x-ui.container>

    <x-tools.related-tools :tools="$relatedTools" title="Our most used tools" />
</x-layouts.app>
