@props(['text' => [], 'accept' => '.jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp', 'formats' => '', 'maxBatch' => 1, 'quickTargets' => []])

<div class="relative flex flex-col items-center justify-center rounded-xl border-2 border-dashed border-line-strong bg-canvas px-4 py-10 text-center transition-colors data-[dragging]:border-brand-500 data-[dragging]:bg-brand-50 sm:py-14" data-dropzone>
    <span class="flex size-14 items-center justify-center rounded-full bg-surface text-brand-600 shadow-card ring-1 ring-line">
        <x-ui.icon name="upload" class="size-6" />
    </span>

    <p class="mt-5 text-lg font-semibold text-ink sm:text-xl">{{ $text['widget_drop_heading'] ?? '' }}</p>
    <p class="mt-1 text-sm text-muted">{{ $text['widget_drop_or'] ?? '' }}</p>

    <label class="btn btn-primary btn-lg mt-3 cursor-pointer focus-within:outline-2 focus-within:outline-offset-2 focus-within:outline-brand-600">
        <x-ui.icon name="image" class="size-5" />
        {{ $text['widget_choose_button'] ?? '' }}
        <input type="file" class="sr-only" accept="{{ $accept }}" data-file-input aria-describedby="upload-help" @if ($maxBatch > 1) multiple @endif>
    </label>

    @if ($quickTargets && ($text['widget_quick_target_label'] ?? '') !== '')
        <div class="mt-4 flex flex-wrap items-center justify-center gap-2" role="group" aria-label="{{ $text['widget_quick_target_label'] }}">
            <span class="text-sm text-muted">{{ $text['widget_quick_target_label'] }}</span>
            @foreach ($quickTargets as $kb)
                <button type="button" class="rounded-full border border-line-strong bg-surface px-3 py-1 text-sm font-medium text-body transition-colors hover:border-brand-400 hover:text-brand-700" data-quick-target="{{ $kb }}">{{ $kb }} KB</button>
            @endforeach
        </div>
    @endif

    @if (($text['widget_drop_privacy'] ?? '') !== '')
        <p class="mt-4 inline-flex items-center gap-1.5 rounded-full bg-success-50 px-3 py-1 text-xs font-medium text-success-700 ring-1 ring-success-600/20">
            <x-ui.icon name="lock" class="size-3.5" /> {{ $text['widget_drop_privacy'] }}
        </p>
    @endif

    <div id="upload-help" class="mt-5 space-y-1 text-sm text-muted">
        <p><span class="font-medium text-body">{{ $text['widget_supported_label'] ?? '' }}</span> {{ $formats }}</p>
        <p><span class="font-medium text-body">{{ $text['widget_max_size_label'] ?? '' }}</span> {{ $text['widget_max_size_value'] ?? '' }}</p>
        @if ($maxBatch > 1 && ($text['widget_batch_hint'] ?? '') !== '')
            <p>{{ str_replace(':max', (string) $maxBatch, $text['widget_batch_hint']) }}</p>
        @endif
        <p class="hidden sm:block">{{ $text['widget_paste_hint'] ?? '' }}</p>
    </div>
</div>
