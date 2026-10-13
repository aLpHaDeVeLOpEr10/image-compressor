@props(['options' => [], 'id' => 'invisible-character', 'text' => []])

@php
    $characters = $options['characters'] ?? [];
    $sizes = $options['sizes'] ?? [];
    $maxCount = $options['max_count'] ?? 10000;
    $generatorCode = $options['generator_code'] ?? ($characters[0]['code'] ?? '3164');
    $settings = [
        'maxCount' => $maxCount,
        'generatorCode' => $generatorCode,
        'characters' => array_map(fn (array $character) => ['code' => $character['code'], 'name' => $character['name']], $characters),
        'messages' => collect($text)->filter(fn (string $value, string $key) => str_starts_with($key, 'invisible_msg_'))->mapWithKeys(fn (string $value, string $key) => [substr($key, 14) => $value])->all(),
    ];
@endphp

@push('scripts')
    @vite('resources/js/invisible-character.js')
@endpush

<section id="{{ $id }}" {{ $attributes->class('scroll-mt-24 space-y-5') }} data-invisible-character data-settings='@json($settings)' aria-label="{{ $text['widget_aria_label'] ?? '' }}">
    <noscript>
        <x-ui.alert type="warning">{{ $text['widget_noscript'] ?? '' }}</x-ui.alert>
    </noscript>

    <div class="grid gap-5 lg:grid-cols-2">
        <div class="flex flex-col gap-5">
            <div class="card flex flex-col p-5 sm:p-6">
                <h2 class="text-center text-xl font-semibold text-ink sm:text-2xl">{{ $text['invisible_method_1_heading'] ?? '' }}</h2>
                <p class="mt-4 text-base leading-7 text-body">{{ $text['invisible_method_1_text'] ?? '' }}</p>
                <div class="mt-6 flex flex-wrap justify-center gap-3">
                    @foreach ($sizes as $size)
                        <x-ui.button class="h-12.5 px-5 text-base whitespace-nowrap" data-copy="{{ $size['code'] }}">
                            <span data-copy-label>{{ $text["invisible_copy_{$size['size']}"] ?? '' }} {{ $size['open'] }}&#x{{ $size['code'] }};{{ $size['close'] }}</span>
                        </x-ui.button>
                    @endforeach
                </div>
            </div>

            <div class="card flex flex-col p-5 sm:p-6">
                <h2 class="text-center text-xl font-semibold text-ink sm:text-2xl">{{ $text['invisible_method_2_heading'] ?? '' }}</h2>
                <p class="mt-4 text-base leading-7 text-body">{{ $text['invisible_method_2_text'] ?? '' }}</p>
                <div class="mt-6 flex h-12.5 items-stretch gap-3">
                    <div class="flex min-w-0 flex-1 items-center overflow-hidden rounded-lg border border-line-strong bg-canvas px-3 py-2" aria-label="{{ $text['invisible_preview_label'] ?? '' }}" role="img">
                        <span class="truncate rounded-sm bg-brand-600 py-1.5 leading-6 whitespace-pre text-white" data-generator-preview>&#x{{ $generatorCode }};</span>
                    </div>
                    <div class="flex shrink-0 overflow-hidden rounded-lg border border-ink">
                        <button type="button" class="flex w-11 items-center justify-center bg-ink text-xl font-semibold text-white hover:bg-body" data-step="-1" aria-label="{{ $text['invisible_decrease_label'] ?? '' }}">&minus;</button>
                        <input id="{{ $id }}-count" type="number" min="1" max="{{ $maxCount }}" value="1" inputmode="numeric" class="w-16 [appearance:textfield] border-0 bg-surface text-center text-base text-ink focus:ring-2 focus:ring-brand-200 focus:outline-none [&::-webkit-inner-spin-button]:appearance-none" aria-label="{{ $text['invisible_count_label'] ?? '' }}" data-generator-count>
                        <button type="button" class="flex w-11 items-center justify-center bg-ink text-xl font-semibold text-white hover:bg-body" data-step="1" aria-label="{{ $text['invisible_increase_label'] ?? '' }}">+</button>
                    </div>
                </div>
                <p class="mt-2 text-sm text-danger-700" data-generator-error hidden></p>
                <div class="mt-4 flex justify-center">
                    <x-ui.button class="h-12.5 min-w-48 text-base" data-generate><span data-copy-label>{{ $text['invisible_generate_button'] ?? '' }}</span></x-ui.button>
                </div>
            </div>
        </div>

        <div class="card flex flex-col p-5 sm:p-6">
            <h2 class="text-xl font-semibold text-ink sm:text-2xl">{{ $text['invisible_test_heading'] ?? '' }}</h2>
            <p class="mt-1 text-base leading-7 text-body">{{ $text['invisible_test_text'] ?? '' }}</p>
            <div class="relative mt-5 flex flex-1 flex-col">
                <textarea rows="6" class="form-input min-h-40 flex-1 resize-y py-3 text-base" placeholder="{{ $text['invisible_test_placeholder'] ?? '' }}" aria-label="{{ $text['invisible_test_heading'] ?? '' }}" spellcheck="false" data-test-input></textarea>
                <button type="button" class="btn btn-secondary absolute top-1/2 left-1/2 h-12.5 -translate-x-1/2 -translate-y-1/2 px-5 text-base text-muted" data-paste hidden>
                    <x-ui.icon name="clipboard" class="size-4.5" />{{ $text['invisible_paste_button'] ?? '' }}
                </button>
            </div>
            <div class="mt-3 flex items-center justify-between gap-3" data-test-footer hidden>
                <p class="text-sm text-body" data-test-count>{{ str_replace(':count', '0', $text['invisible_msg_characters'] ?? '') }}</p>
                <div class="flex items-center gap-1">
                    <button type="button" class="btn btn-ghost p-2" data-test-copy aria-label="{{ $text['invisible_test_copy_label'] ?? '' }}" title="{{ $text['invisible_test_copy_label'] ?? '' }}">
                        <x-ui.icon name="clipboard" />
                    </button>
                    <button type="button" class="btn btn-ghost p-2" data-test-clear aria-label="{{ $text['invisible_test_clear_label'] ?? '' }}" title="{{ $text['invisible_test_clear_label'] ?? '' }}">
                        <x-ui.icon name="trash" />
                    </button>
                </div>
            </div>
        </div>
    </div>

    <div class="card p-5 sm:p-6">
        <h2 class="text-xl font-semibold text-ink sm:text-2xl">{{ $text['invisible_list_heading'] ?? '' }}</h2>
        @if (($text['invisible_list_description'] ?? '') !== '')
            <p class="mt-1 text-base leading-7 text-body">{{ $text['invisible_list_description'] }}</p>
        @endif
        <ul class="mt-5 grid gap-2 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($characters as $character)
                <li class="flex items-center justify-between gap-3 rounded-lg border border-line bg-canvas px-3 py-2.5">
                    <div class="min-w-0">
                        <p class="truncate text-sm font-medium text-ink">{{ $character['name'] }}</p>
                        <p class="text-xs text-muted">
                            <code>U+{{ $character['code'] }}</code> · <code>&amp;#x{{ $character['code'] }};</code> · {{ $text["invisible_width_{$character['width']}"] ?? '' }}
                        </p>
                    </div>
                    <button type="button" class="btn btn-secondary shrink-0 px-3 py-1.5 text-xs" data-copy="{{ $character['code'] }}" aria-label="{{ $text['invisible_copy_short'] ?? '' }}: {{ $character['name'] }}">
                        <x-ui.icon name="clipboard" class="size-4" />
                        <span data-copy-label>{{ $text['invisible_copy_short'] ?? '' }}</span>
                    </button>
                </li>
            @endforeach
        </ul>
    </div>

    <div class="card p-5 sm:p-6">
        <h2 class="text-xl font-semibold text-ink sm:text-2xl">{{ $text['invisible_checker_heading'] ?? '' }}</h2>
        <p class="mt-1 text-base leading-7 text-body">{{ $text['invisible_checker_text'] ?? '' }}</p>
        <textarea id="{{ $id }}-checker" rows="4" class="form-input mt-5 font-mono" placeholder="{{ $text['invisible_checker_placeholder'] ?? '' }}" aria-label="{{ $text['invisible_checker_heading'] ?? '' }}" spellcheck="false" data-checker-input></textarea>

        <div class="mt-3 text-sm" data-checker-result hidden>
            <p class="font-medium text-ink" data-checker-summary></p>
            <ul class="mt-2 flex flex-wrap gap-2" data-checker-list></ul>
        </div>

        <div class="mt-4 flex flex-wrap gap-2">
            <x-ui.button variant="secondary" icon="trash" data-checker-remove disabled>{{ $text['invisible_remove_button'] ?? '' }}</x-ui.button>
            <x-ui.button variant="ghost" icon="clipboard" data-checker-copy disabled>{{ $text['invisible_copy_text_button'] ?? '' }}</x-ui.button>
        </div>
    </div>

    <p class="sr-only" aria-live="polite" data-live-region></p>

    <div class="flex items-start justify-center gap-2.5 text-xs leading-5 text-muted">
        <x-ui.icon name="lock" class="mt-0.5 size-4 text-success-700" />
        <p>
            {{ $text['widget_privacy_note'] ?? '' }}
            @if (($text['widget_privacy_link'] ?? '') !== '')
                <a href="{{ route('pages.privacy-policy') }}" class="link">{{ $text['widget_privacy_link'] ?? '' }}</a>
            @endif
        </p>
    </div>
</section>
