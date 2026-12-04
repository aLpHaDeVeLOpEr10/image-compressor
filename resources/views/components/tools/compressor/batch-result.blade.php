@props(['text' => [], 'nextTools' => collect()])

{{-- Results of a batch: totals, a ZIP of every compressed image and one row per image. Filled in by resources/js/compressor/index.js. --}}
<div class="flex flex-col gap-6">
    <div class="flex flex-col gap-4 rounded-xl border border-line bg-canvas p-4 sm:flex-row sm:items-center sm:justify-between sm:p-5">
        <div class="flex items-center gap-3">
            <span class="flex size-11 shrink-0 items-center justify-center rounded-full bg-success-50 text-success-700 ring-1 ring-success-600/20">
                <x-ui.icon name="check" class="size-5" stroke-width="2.25" />
            </span>
            <div>
                <p class="text-lg font-bold text-ink focus:outline-none sm:text-xl" data-batch-headline tabindex="-1"></p>
                <p class="text-sm text-muted" data-batch-detail></p>
            </div>
        </div>
        <button type="button" class="btn btn-primary btn-lg" data-batch-zip>
            <x-ui.icon name="download" class="size-5" /> <span data-batch-zip-label>{{ $text['widget_batch_zip_button'] ?? '' }}</span>
        </button>
    </div>

    <ul class="divide-y divide-line overflow-hidden rounded-xl border border-line" data-batch-results></ul>

    @if ($nextTools->isNotEmpty() && ($text['widget_next_heading'] ?? '') !== '')
        <div class="rounded-xl border border-line p-4">
            <p class="text-sm font-semibold text-ink">{{ $text['widget_next_heading'] }}</p>
            <ul class="mt-2 flex flex-wrap gap-2">
                @foreach ($nextTools as $nextTool)
                    <li><a href="{{ $nextTool->url() }}" class="inline-flex items-center gap-1.5 rounded-full border border-line-strong bg-surface px-3 py-1 text-sm font-medium text-body hover:border-brand-400 hover:text-brand-700"><x-ui.icon :name="$nextTool->icon" class="size-4" />{{ $nextTool->name }}</a></li>
                @endforeach
            </ul>
        </div>
    @endif

    <button type="button" class="btn btn-secondary self-start" data-install hidden>
        <x-ui.icon name="download" class="size-4" /> {{ $text['widget_install_button'] ?? '' }}
    </button>

    <div class="flex flex-col gap-2 sm:flex-row sm:justify-end">
        <button type="button" class="btn btn-secondary" data-adjust>
            <x-ui.icon name="sliders" class="size-4" /> {{ $text['widget_adjust_button'] ?? '' }}
        </button>
        <button type="button" class="btn btn-secondary" data-reset>
            <x-ui.icon name="refresh" class="size-4" /> {{ $text['widget_another_button'] ?? '' }}
        </button>
    </div>
</div>
