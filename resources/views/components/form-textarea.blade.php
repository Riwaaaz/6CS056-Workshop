@props(['name', 'label', 'value' => ''])

<div>
    <label for="{{ $name }}" class="block text-sm font-semibold text-navy-900">{{ $label }}</label>
    <textarea id="{{ $name }}" name="{{ $name }}" {{ $attributes->merge(['rows' => 3])->class([
        'mt-1 block w-full rounded-xl border bg-white px-4 py-2.5 text-navy-900 focus:border-clay-400 focus:ring-2 focus:ring-clay-100 focus:outline-none',
        'border-red-500' => $errors->has($name),
        'border-cream-300' => ! $errors->has($name),
    ]) }}>{{ old($name, $value) }}</textarea>
    @error($name)
        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
    @enderror
</div>
