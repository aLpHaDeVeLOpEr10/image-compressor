@props(['text' => []])

{{-- The images of a batch, shown instead of the single-image preview. Rows are rendered by resources/js/compressor/index.js. --}}
<div class="min-w-0" data-batch-panel hidden>
    <div class="flex items-baseline justify-between gap-3">
        <p class="text-base font-semibold text-ink">{{ $text['widget_batch_heading'] ?? '' }}</p>
        <p class="text-sm text-muted" data-batch-count></p>
    </div>
    <ul class="mt-3 divide-y divide-line overflow-hidden rounded-xl border border-line" data-batch-list></ul>
    <ul class="mt-3 space-y-2" data-batch-skipped></ul>
</div>
