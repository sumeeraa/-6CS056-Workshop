@props([
    'name',
    'label',
    'value' => null,
    'required' => false
])

<div class="mb-5">

    <label for="{{ $name }}"
           class="mb-2 block text-sm font-semibold text-gray-700">
        {{ $label }}

        @if($required)
            <span class="text-red-500">*</span>
        @endif
    </label>

    <textarea
        name="{{ $name }}"
        id="{{ $name }}"
        rows="4"
        @class([
            'w-full rounded-lg border bg-white px-4 py-3 text-gray-700 outline-none transition focus:ring-2',
            'border-red-400 focus:border-red-400 focus:ring-red-100' => $errors->has($name),
            'border-gray-300 focus:border-pink-400 focus:ring-pink-100' => !$errors->has($name),
        ])
        @required($required)
        {{ $attributes }}
    >{{ old($name, $value) }}</textarea>

    @error($name)
        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
    @enderror

</div>
