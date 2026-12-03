<?php

use App\Http\Controllers\CompressImageController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\SeoController;
use App\Http\Controllers\ToolController;
use App\Http\Middleware\RequireSameOrigin;
use App\Tools\ToolRegistry;
use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\Support\Facades\Route;
use Illuminate\View\Middleware\ShareErrorsFromSession;

/*
| Public pages are stateless: no session, no cookies and no database write per visit, so responses are fast and can be
| cached by browsers and the web server. Only the contact form (and the admin) use a session.
*/
$sessionMiddleware = [StartSession::class, ShareErrorsFromSession::class, PreventRequestForgery::class];
// Browsers and proxies may store pages but must revalidate them (a cheap 304 via the ETag), so a deploy is picked up at
// once and no cached page ever points at built assets that the deploy has removed.
$publicCache = 'cache.headers:public;no_cache;etag';

Route::withoutMiddleware($sessionMiddleware)->middleware($publicCache)->group(function () {
    Route::get('/', [ToolController::class, 'show'])
        ->defaults('tool', config('tools.primary'))
        ->name('home');

    Route::prefix(config('tools.prefix'))->group(function () {
        $slugs = ToolRegistry::routeSlugs();

        foreach (array_diff(config('tools.pages'), [config('tools.primary')]) as $tool) {
            Route::get($slugs[$tool] ?? $tool, [ToolController::class, 'show'])
                ->defaults('tool', $tool)
                ->name("tools.{$tool}");
        }

        // Tools added in the admin, resolved from the database per request.
        Route::get('{slug}', [ToolController::class, 'showCustom'])
            ->where('slug', '[a-z0-9]+(?:-[a-z0-9]+)*')
            ->name('tools.custom');
    });

    Route::get('about-us', [PageController::class, 'about'])->name('pages.about');
    Route::get('editorial-policy', [PageController::class, 'editorial'])->name('pages.editorial');
    Route::get('faq', [PageController::class, 'faq'])->name('pages.faq');

    foreach (array_keys(PageController::LEGAL_PAGES) as $page) {
        Route::get($page, [PageController::class, 'legal'])
            ->defaults('page', $page)
            ->name("pages.{$page}");
    }

    Route::get('sitemap.xml', [SeoController::class, 'sitemap'])->name('seo.sitemap');
    Route::get('robots.txt', [SeoController::class, 'robots'])->name('seo.robots');
    Route::get('llms.txt', [SeoController::class, 'llms'])->name('seo.llms');
    Route::get('site.webmanifest', [SeoController::class, 'manifest'])->name('seo.manifest');
});

Route::post('process/compress', CompressImageController::class)
    ->withoutMiddleware($sessionMiddleware)
    ->middleware([RequireSameOrigin::class, 'throttle:compress'])
    ->name('process.compress');

Route::get('contact-us', [ContactController::class, 'show'])->name('pages.contact');
Route::post('contact-us', [ContactController::class, 'store'])
    ->middleware('throttle:contact')
    ->name('pages.contact.store');

/*
| Language versions of tools, created as child tools in the admin: /{locale} for the homepage, /{locale}/{slug} otherwise.
| Resolved from the database per request, so new languages and slug changes need no route cache refresh. Kept last so
| the catch-all pattern never shadows the routes above.
*/
Route::get('{locale}/{slug?}', [ToolController::class, 'showLocalized'])
    ->withoutMiddleware($sessionMiddleware)
    ->middleware($publicCache)
    ->whereIn('locale', array_keys(config('tools.languages')))
    ->where('slug', '[a-z0-9]+(?:-[a-z0-9]+)*')
    ->name('tools.localized');
