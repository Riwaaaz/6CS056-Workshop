@props(['name', 'label', 'options' => [], 'value' => ''])

<div>
    <label for="{{ $name }}" class="block text-sm font-semibold text-navy-900">{{ $label }}</label>
    <select id="{{ $name }}" name="{{ $name }}" {{ $attributes->class([
        'mt-1 block w-full rounded-xl border bg-white px-4 py-2.5 text-navy-900 focus:border-clay-400 focus:ring-2 focus:ring-clay-100 focus:outline-none',
        'border-red-500' => $errors->has($name),
        'border-cream-300' => ! $errors->has($name),
    ]) }}>
        @foreach($options as $option)
            <option value="{{ $option }}" @selected(old($name, $value) === $option)>
                {{ $option }}
            </option>
        @endforeach
    </select>
    @error($name)
        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
    @enderror
</div>
