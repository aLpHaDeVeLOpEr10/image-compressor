<?php

namespace Tests\Feature;

use App\Models\User;
use App\Providers\AppServiceProvider;
use App\Support\Figures;
use App\Tools\ToolPage;
use App\Tools\ToolRegistry;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class PublicPagesTest extends TestCase
{
    use RefreshDatabase;

    public static function pages(): array
    {
        $tools = [
            'compress-jpeg', 'compress-png', 'compress-webp',
            'compress-image-to-20kb', 'compress-image-to-50kb', 'compress-image-to-100kb', 'compress-image-to-200kb', 'compress-image-to-500kb', 'compress-image-to-1mb',
            'mb-to-kb', 'compress-signature', 'compress-photo-for-online-form',
            'resize-image', 'resize-image-to-pixels', 'passport-photo-size-reducer', 'avif-to-jpg', 'jpg-to-png',
            'png-to-jpg', 'jpg-to-webp', 'png-to-webp', 'webp-to-jpg', 'invisible-character',
        ];

        return collect([
            '/', ...array_map(fn (string $tool) => "/tools/{$tool}", $tools), '/about-us', '/editorial-policy', '/contact-us', '/faq', '/privacy-policy', '/terms-and-conditions',
            '/cookie-policy', '/disclaimer',
        ])->mapWithKeys(fn (string $path) => [$path => [$path]])->all();
    }

    #[DataProvider('pages')]
    public function test_page_renders_with_seo_essentials(string $path): void
    {
        config(['site.indexable' => true]);

        $html = $this->get($path)->assertOk()->getContent();

        $this->assertSame(1, substr_count($html, '<h1'), 'Exactly one h1 expected');
        $this->assertMatchesRegularExpression('#<title>[^<]{10,}</title>#', $html);
        $this->assertStringContainsString('<meta name="description"', $html);
        $this->assertStringContainsString('<link rel="canonical" href="'.url($path === '/' ? '' : $path).'"', $html);
        $this->assertStringContainsString('max-image-preview:large', $html);
        $this->assertStringContainsString('property="og:image:alt"', $html);
        $this->assertSame(1, substr_count($html, 'application/ld+json'), 'One JSON-LD graph expected');

        preg_match('#<script type="application/ld\+json">(.*?)</script>#s', $html, $match);
        $types = collect(json_decode($match[1], true)['@graph'])->pluck('@type');
        $this->assertContains('Organization', $types);
        $this->assertContains('WebSite', $types);
    }

    public function test_tool_pages_have_unique_titles_descriptions_and_existing_figures(): void
    {
        $tools = app(ToolRegistry::class)->all();

        $this->assertSame($tools->count(), $tools->pluck('title')->unique()->count(), 'Tool titles must be unique');
        $this->assertSame($tools->count(), $tools->pluck('description')->unique()->count(), 'Tool descriptions must be unique');
        $this->assertSame($tools->count(), $tools->pluck('h1')->unique()->count(), 'Tool H1s must be unique');

        $tools->each(function (ToolPage $tool) {
            $this->assertNotSame('', $tool->summary, "{$tool->key} needs a summary");

            if ($tool->widget !== 'compressor' && $tool->figure === null) {
                return;
            }

            $this->assertNotNull(Figures::get($tool->figure), "{$tool->key} references a missing figure");
            $this->assertFileExists(public_path(Figures::get($tool->figure)['src']));
        });
    }

    public function test_homepage_is_the_image_compressor_tool(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('data-compressor', false)
            ->assertSee('"@type":"WebApplication"', false)
            ->assertSee('"url":"'.route('home').'"', false)
            ->assertSee('id="jpg"', false)
            ->assertSee('id="png"', false)
            ->assertSee('id="webp"', false)
            ->assertSee('id="target-size"', false)
            ->assertSee(url('/tools/png-to-jpg'))
            ->assertSeeInOrder(['id="related-tools-heading"', url('/tools/compress-jpeg'), url('/tools/compress-image-to-100kb'), url('/tools/png-to-jpg')], false);

        $this->get('/sitemap.xml')->assertDontSee('/tools/image-compressor');
    }

    public function test_converter_page_describes_the_application_entity(): void
    {
        $this->get('/tools/png-to-jpg')
            ->assertOk()
            ->assertSee('"@type":"WebApplication"', false)
            ->assertSee('"name":"PicsCompressor PNG to JPG Converter"', false)
            ->assertSee('"output":"image\/jpeg"', false)
            ->assertSee('<figure', false)
            ->assertSee('Short answer');
    }

    public function test_invisible_character_page_offers_copyable_characters_as_a_utility_app(): void
    {
        $html = $this->get('/tools/invisible-character')
            ->assertOk()
            ->assertSee('data-invisible-character', false)
            ->assertDontSee('data-compressor', false)
            ->assertSeeInOrder(['data-copy="FFA0"', 'data-copy="2800"', 'data-copy="3164"'], false)
            ->assertSee('Test Your Blank Text')
            ->assertSeeInOrder(['How to use an invisible character', 'Blank space copy and paste', 'Where to use invisible characters', 'Blank characters and zero-width characters'])
            ->assertSee('&amp;#x3164;', false)
            ->assertSee('"applicationCategory":"UtilitiesApplication"', false)
            ->assertDontSee('image compression FAQ')
            ->getContent();

        $settings = $this->widgetSettings($html);
        $this->assertSame(['code' => '3164', 'name' => 'Hangul Filler'], $settings['characters'][0]);
        $this->assertSame(10000, $settings['maxCount']);
        $this->assertSame('3164', $settings['generatorCode']);
        $this->assertArrayHasKey('copy_failed', $settings['messages']);

        $this->get('/tools/png-to-jpg')->assertSee('"applicationCategory":"MultimediaApplication"', false);
        $this->get('/llms.txt')->assertSee('## Text tools')->assertSee(url('/tools/invisible-character'));
    }

    public function test_converter_pages_only_accept_their_own_input_format(): void
    {
        $pngToJpg = $this->get('/tools/png-to-jpg')
            ->assertOk()
            ->assertSee('accept=".png,image/png"', false)
            ->assertSee('Supported:</span> PNG', false)
            ->getContent();

        $this->assertSame(['image/png'], $this->widgetSettings($pngToJpg)['input']);
        $this->assertSame('PNG', $this->widgetSettings($pngToJpg)['inputLabel']);

        $jpgToWebp = $this->get('/tools/jpg-to-webp')
            ->assertOk()
            ->assertSee('accept=".jpg,.jpeg,image/jpeg"', false)
            ->assertSee('Supported:</span> JPG, JPEG', false)
            ->getContent();

        $this->assertSame(['image/jpeg'], $this->widgetSettings($jpgToWebp)['input']);

        $homepage = $this->get('/')
            ->assertOk()
            ->assertSee('accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"', false)
            ->assertSee('Supported:</span> JPG, JPEG, PNG, WebP', false)
            ->getContent();

        $this->assertSame(['image/jpeg', 'image/png', 'image/webp'], $this->widgetSettings($homepage)['input']);
    }

    /**
     * The compressor widget's settings, read back from the data-settings attribute on the rendered page.
     *
     * @return array<string, mixed>
     */
    private function widgetSettings(string $html): array
    {
        $this->assertSame(1, preg_match("/data-settings='([^']+)'/", $html, $match), 'Widget settings expected on the page');

        return json_decode(html_entity_decode($match[1], ENT_QUOTES), true, flags: JSON_THROW_ON_ERROR);
    }

    public function test_about_page_shows_the_configured_team_and_address(): void
    {
        config([
            'site.address' => '1 Test Road, Testville 12345',
            'site.team' => [
                ['name' => 'Ada Tester', 'role' => 'Founder & developer', 'bio' => 'Builds the compressor.', 'photo' => 'images/team/ada.webp', 'founder' => true, 'links' => ['LinkedIn' => 'https://www.linkedin.com/in/ada-tester']],
                ['name' => 'Ben Writer', 'role' => 'Editor'],
            ],
        ]);

        $html = $this->get('/about-us')
            ->assertOk()
            ->assertSee('The people behind')
            ->assertSee('Ada Tester')
            ->assertSee('Founder &amp; developer', false)
            ->assertSee('alt="Ada Tester"', false)
            ->assertSee('1 Test Road, Testville 12345')
            ->getContent();

        preg_match('#<script type="application/ld\+json">(.*?)</script>#s', $html, $match);
        $organization = collect(json_decode($match[1], true)['@graph'])->firstWhere('@type', 'Organization');
        $this->assertSame('Ada Tester', $organization['founder'][0]['name']);
        $this->assertSame(['https://www.linkedin.com/in/ada-tester'], $organization['founder'][0]['sameAs']);
        $this->assertSame('Ben Writer', $organization['member'][0]['name']);
        $this->assertSame('1 Test Road, Testville 12345', $organization['address']['streetAddress']);

        $this->get('/contact-us')->assertOk()->assertSee('1 Test Road, Testville 12345');
    }

    public function test_about_page_shows_no_team_section_until_one_is_configured(): void
    {
        config(['site.team' => [], 'site.address' => null]);

        $this->get('/about-us')->assertOk()->assertDontSee('The people behind')->assertDontSee('Postal address');
    }

    public function test_the_homepage_compressor_has_no_duplicate_urls(): void
    {
        foreach (['/tools/image-compressor', '/tools/compress-jpg', '/tools/compress-image'] as $path) {
            $this->get($path)->assertNotFound();
        }
    }

    public function test_landing_pages_preset_the_compressor_for_their_intent(): void
    {
        $this->get('/tools/compress-png')->assertOk()->assertSee('accept=".png,image/png"', false);

        $this->get('/tools/compress-image-to-100kb')
            ->assertOk()
            ->assertSee('name="target" value="100" class="sr-only" checked', false)
            ->assertSee('name="output" value="image/jpeg" class="sr-only" checked', false);

        $this->get('/tools/compress-image-to-20kb')
            ->assertOk()
            ->assertSee('name="target" value="custom" class="sr-only" data-target-custom-radio checked', false);
    }

    public function test_avif_is_only_accepted_on_pages_that_opt_in(): void
    {
        $this->get('/')->assertOk()->assertDontSee('.avif', false);

        $this->get('/tools/avif-to-jpg')
            ->assertOk()
            ->assertSee('accept=".avif,image/avif"', false)
            ->assertSee('name="output" value="image/jpeg" class="sr-only" checked', false)
            ->assertDontSee('name="output" value="original"', false)
            ->assertDontSee('name="output" value="image/webp"', false);
    }

    public function test_jpg_to_png_offers_only_lossless_png_output(): void
    {
        $this->get('/tools/jpg-to-png')
            ->assertOk()
            ->assertSee('accept=".jpg,.jpeg,image/jpeg"', false)
            ->assertSee('name="output" value="image/png" class="sr-only" checked', false)
            ->assertSee('name="quality" min="10" max="100" step="1" value="100"', false)
            ->assertDontSee('name="output" value="image/jpeg"', false);

        $this->get('/')->assertOk()->assertDontSee('name="output" value="image/png"', false);
    }

    public function test_resize_and_crop_controls_appear_only_on_resize_pages(): void
    {
        $this->get('/')->assertOk()->assertDontSee('data-frame-width', false);

        $this->get('/tools/resize-image')
            ->assertOk()
            ->assertSee('data-frame-width', false)
            ->assertSee('name="frame_preset" value="1" class="sr-only" data-frame-preset checked', false)
            ->assertSee('name="frame_lock" value="1" class="size-4 rounded border-line-strong text-brand-600" data-frame-lock checked', false);

        $this->get('/tools/resize-image-to-pixels')->assertOk()->assertSee('1920 × 1080')->assertSee('data-frame-zoom', false);

        $passport = $this->get('/tools/passport-photo-size-reducer')->assertOk();
        $passport->assertSee('35 × 45 mm · 700 × 900')->assertDontSee('data-frame-lock checked', false);
        $passport->assertSee('https://www.gov.uk/photos-for-passports', false);
    }

    public function test_batch_upload_is_offered_except_on_resize_and_crop_pages(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('data-file-input aria-describedby="upload-help"  multiple', false)
            ->assertSee('You can select up to 20 images at once.')
            ->assertSee('data-batch-panel', false)
            ->assertSee('data-stage="batch-result"', false);

        $this->get('/tools/png-to-jpg')->assertOk()->assertSee('Select or drop up to 20 PNG files');
        $this->get('/tools/webp-to-jpg')->assertOk()->assertSee('Convert up to 20 images at once');

        foreach (['/tools/resize-image', '/tools/passport-photo-size-reducer'] as $path) {
            $this->get($path)->assertOk()->assertDontSee('data-batch-panel', false)->assertDontSee('You can select up to');
        }
    }

    public function test_manifest_makes_the_site_installable(): void
    {
        $manifest = $this->get('/site.webmanifest')->assertOk()->json();

        $this->assertSame('standalone', $manifest['display']);
        $this->assertContains('192x192', array_column($manifest['icons'], 'sizes'));
        $this->assertContains('512x512', array_column($manifest['icons'], 'sizes'));
        $this->assertFileExists(public_path(config('site.assets.icon_192')));
    }

    public function test_quick_target_chips_appear_only_without_a_preset_size(): void
    {
        $this->get('/')->assertOk()->assertSee('data-quick-target="20"', false)->assertSee('data-quick-target="500"', false);

        foreach (['/tools/compress-image-to-100kb', '/tools/resize-image'] as $path) {
            $this->get($path)->assertOk()->assertDontSee('data-quick-target', false);
        }
    }

    public function test_result_screen_suggests_next_tools_but_not_the_current_page(): void
    {
        $this->get('/tools/resize-image')
            ->assertOk()
            ->assertSee('What next?')
            ->assertDontSee('href="'.url('/tools/resize-image').'" class="inline-flex', false)
            ->assertSee('href="'.url('/tools/jpg-to-webp').'" class="inline-flex', false);
    }

    public function test_privacy_claim_is_shown_inside_the_upload_box(): void
    {
        $this->get('/')->assertOk()->assertSee('Private: in modern browsers your images never leave your device.');
    }

    public function test_image_pages_do_not_link_to_the_text_tools(): void
    {
        foreach (['/', '/tools/compress-jpeg', '/tools/png-to-jpg'] as $path) {
            $this->get($path)->assertOk()->assertDontSee('href="'.url('/tools/invisible-character').'"', false);
        }

        $this->get('/tools/invisible-character')->assertOk();
    }

    public function test_target_size_pages_link_to_their_neighbours_and_the_hub(): void
    {
        $chain = ['20kb', '50kb', '100kb', '200kb', '500kb', '1mb'];

        foreach ($chain as $index => $size) {
            $response = $this->get("/tools/compress-image-to-{$size}")->assertOk();
            $response->assertSee('<a href="'.url('/').'">image compressor</a>', false);

            foreach (array_filter([$chain[$index - 1] ?? null, $chain[$index + 1] ?? null]) as $neighbour) {
                $response->assertSee('href="'.url("/tools/compress-image-to-{$neighbour}").'">compress to', false);
            }
        }
    }

    public function test_homepage_sections_link_down_to_their_landing_pages(): void
    {
        $response = $this->get('/')->assertOk();
        $anchors = [
            'compress-jpeg' => 'JPEG compressor',
            'compress-png' => 'PNG compressor',
            'compress-webp' => 'WebP compressor',
            'compress-image-to-20kb' => 'Compress to 20 KB',
            'compress-image-to-50kb' => 'Compress to 50 KB',
            'compress-image-to-100kb' => 'Compress to 100 KB',
            'compress-image-to-200kb' => 'Compress to 200 KB',
            'compress-image-to-500kb' => 'Compress to 500 KB',
            'compress-image-to-1mb' => 'Compress to 1 MB',
        ];

        foreach ($anchors as $tool => $text) {
            $response->assertSee('<a href="'.url("/tools/{$tool}").'">'.$text.'</a>', false);
        }
    }

    public function test_blog_no_longer_exists(): void
    {
        $this->get('/blog')->assertNotFound();
        $this->get('/blog/jpg-vs-png-vs-webp')->assertNotFound();
        $this->get('/sitemap.xml')->assertDontSee('/blog');
    }

    public function test_sitemap_lists_indexable_urls_with_lastmod_and_images(): void
    {
        $this->get('/sitemap.xml')
            ->assertOk()
            ->assertHeader('Content-Type', 'application/xml; charset=UTF-8')
            ->assertSee(url('/tools/webp-to-jpg'))
            ->assertSee(url('/privacy-policy'))
            ->assertSee('<lastmod>', false)
            ->assertSee('<image:loc>'.asset('images/examples/png-to-jpg-transparency.webp').'</image:loc>', false)
            ->assertDontSee('<loc>'.url('/sitemap').'</loc>', false)
            ->assertDontSee('process/compress');
    }

    public function test_robots_txt_and_headers_follow_indexable_setting(): void
    {
        config(['site.indexable' => true]);
        $this->get('/robots.txt')
            ->assertOk()
            ->assertSee('Disallow: /process/')
            ->assertSee('Disallow: /up')
            ->assertSee('Sitemap: '.url('/sitemap.xml'));
        $this->get('/')->assertHeaderMissing('X-Robots-Tag');

        config(['site.indexable' => false]);
        $this->get('/robots.txt')->assertDontSee("Disallow: /\n", false);
        $this->get('/')->assertHeader('X-Robots-Tag', 'noindex, nofollow')->assertSee('noindex, nofollow', false);
    }

    public function test_llms_txt_lists_tools_and_pages(): void
    {
        $this->get('/llms.txt')
            ->assertOk()
            ->assertSee('# PicsCompressor')
            ->assertSee(url('/tools/png-to-jpg'))
            ->assertSee(url('/faq'))
            ->assertDontSee('/blog');
    }

    public function test_placeholder_identity_values_are_never_rendered(): void
    {
        config([
            'site.company_name' => '[Company Name]',
            'site.legal.jurisdiction' => '[Jurisdiction]',
        ]);

        foreach (['/privacy-policy', '/terms-and-conditions', '/contact-us', '/about-us', '/cookie-policy'] as $path) {
            $this->get($path)
                ->assertOk()
                ->assertDontSee('[Company Name]')
                ->assertDontSee('[Jurisdiction]')
                ->assertDontSee('[Hosting Provider]')
                ->assertDontSee('example.com');
        }
    }

    public function test_configured_identity_appears_in_legal_pages_and_structured_data(): void
    {
        config(['site.company_name' => 'Pixel Works Ltd', 'site.legal.jurisdiction' => 'England and Wales']);

        $this->get('/terms-and-conditions')->assertSee('Pixel Works Ltd')->assertSee('laws of England and Wales');
        $this->get('/')->assertSee('"legalName":"Pixel Works Ltd"', false)->assertDontSee('mailto:', false);
    }

    public function test_launch_check_fails_until_the_site_is_configured(): void
    {
        config(['app.url' => 'http://127.0.0.1:8000', 'site.indexable' => false, 'site.company_name' => null]);
        $this->artisan('site:launch-check')->assertFailed();

        config([
            'app.url' => 'https://compresspix.com',
            'app.debug' => false,
            'site.indexable' => true,
            'site.company_name' => 'Pixel Works Ltd',
            'site.country' => 'United Kingdom',
            'site.legal.hosting_provider' => 'Example Hosting',
            'site.legal.jurisdiction' => 'England and Wales',
            'site.legal.contact_retention' => '12 months',
            'site.legal.log_retention' => '30 days',
        ]);
        $this->artisan('site:launch-check')->assertSuccessful();
    }

    public function test_search_console_verification_is_rendered_on_public_pages_only(): void
    {
        config(['site.google_site_verification' => 'test-verification-token']);

        $this->get('/')->assertSee('<meta name="google-site-verification" content="test-verification-token">', false);
        $this->get('/tools/png-to-jpg')->assertSee('content="test-verification-token"', false);

        $this->actingAs(User::factory()->admin()->create())
            ->get('/admin')
            ->assertOk()
            ->assertDontSee('google-site-verification', false);

        config(['site.google_site_verification' => null]);

        $this->get('/')->assertDontSee('google-site-verification', false);
    }

    public static function statelessPages(): array
    {
        return array_diff_key([...self::pages(), '/sitemap.xml' => ['/sitemap.xml']], ['/contact-us' => true]);
    }

    #[DataProvider('statelessPages')]
    public function test_public_pages_are_stateless_and_cacheable(string $path): void
    {
        $response = $this->get($path)->assertOk();

        $this->assertEmpty($response->headers->getCookies(), 'Public pages must not set cookies');
        $this->assertStringContainsString('public', (string) $response->headers->get('Cache-Control'));
        $this->assertStringContainsString('no-cache', (string) $response->headers->get('Cache-Control'));
        $response->assertHeader('ETag');
        $this->assertStringNotContainsString('name="csrf-token"', $response->getContent());
    }

    public function test_unchanged_public_pages_are_revalidated_with_a_304(): void
    {
        // @fonts prints its preload tag only on the first render in a process, so warm up before taking the ETag.
        $this->get('/tools/png-to-jpg')->assertOk();
        $etag = $this->get('/tools/png-to-jpg')->assertOk()->headers->get('ETag');

        $this->withHeader('If-None-Match', $etag)->get('/tools/png-to-jpg')->assertStatus(304);
    }

    public function test_contact_page_keeps_its_session_for_the_form(): void
    {
        $this->get('/contact-us')
            ->assertOk()
            ->assertCookie(config('session.cookie'))
            ->assertSee('name="_token"', false);
    }

    public function test_security_headers_are_sent(): void
    {
        $this->get('/')
            ->assertHeader('X-Content-Type-Options', 'nosniff')
            ->assertHeader('X-Frame-Options', 'SAMEORIGIN');
    }

    public function test_admin_area_is_not_publicly_accessible(): void
    {
        $this->get('/admin')->assertNotFound();
        $this->get('/admin/login')->assertNotFound();
    }

    public function test_canonical_uses_app_url_when_requested_on_another_host(): void
    {
        config(['app.url' => 'https://picscompressor.test']);
        (new AppServiceProvider($this->app))->boot();

        $html = $this->get('https://www.picscompressor.test/tools/png-to-jpg')->assertOk()->getContent();

        $this->assertStringContainsString('<link rel="canonical" href="https://picscompressor.test/tools/png-to-jpg"', $html);
        $this->assertStringNotContainsString('https://www.picscompressor.test', $html);
    }
}
