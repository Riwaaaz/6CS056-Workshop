@props(['variant' => 'primary', 'href' => null])

@php
    // Styles shared by every button
    $base = 'inline-block cursor-pointer rounded-full border px-5 py-2 text-center text-sm font-medium disabled:cursor-not-allowed disabled:opacity-50';

    // Colours for each type of action
    $colours = [
        'primary'   => 'border-navy-700 bg-navy-700 text-white hover:border-navy-900 hover:bg-navy-900',
        'secondary' => 'border-navy-900 bg-transparent text-navy-900 hover:bg-navy-100',
        'danger'    => 'border-clay-600 bg-transparent text-clay-600 hover:bg-clay-600 hover:text-white',
    ][$variant];
@endphp

{{-- With a href it is a link, without one it is a real button --}}
@if($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => "$base $colours"]) }}>{{ $slot }}</a>
@else
    <button {{ $attributes->merge(['class' => "$base $colours"]) }}>{{ $slot }}</button>
@endif
