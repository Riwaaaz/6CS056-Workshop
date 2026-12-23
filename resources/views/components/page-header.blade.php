@props(['label', 'title', 'description' => null])

{{-- Small label, page heading and description. Buttons go in the slot --}}
<div class="mb-8 flex flex-col gap-4 md:flex-row md:items-end md:justify-between">
    <div class="border-l-4 border-clay-400 pl-4">
        <p class="text-xs font-semibold tracking-widest text-clay-600 uppercase">{{ $label }}</p>
        <h1 class="mt-1 font-serif text-3xl font-bold md:text-4xl">{{ $title }}</h1>
        @if($description)
            <p class="mt-2 text-navy-600">{{ $description }}</p>
        @endif
    </div>
    {{ $slot }}
</div>
