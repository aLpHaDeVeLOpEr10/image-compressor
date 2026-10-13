@props(['tools', 'title' => 'Related tools', 'description' => null, 'cta' => 'Open tool'])

@if ($tools->isNotEmpty())
    <section {{ $attributes->class('section border-t border-line bg-canvas') }} aria-labelledby="related-tools-heading">
        <x-ui.container>
            <x-ui.section-heading id="related-tools-heading" :title="$title" :description="$description" />
            {{-- Four tools fill one row of four; other counts use rows of three with the last row centered. --}}
            <div class="mt-10 flex flex-wrap justify-center gap-4">
                @foreach ($tools as $tool)
                    <div @class(['flex w-full sm:w-[calc(50%-0.5rem)] [&>*]:w-full', 'lg:w-[calc(25%-0.75rem)]' => $tools->count() === 4, 'lg:w-[calc(33.333%-0.667rem)]' => $tools->count() !== 4])>
                        <x-tools.tool-card :tool="$tool" :cta="$cta" />
                    </div>
                @endforeach
            </div>
        </x-ui.container>
    </section>
@endif
