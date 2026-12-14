@props(['name', 'label', 'type' => 'text', 'value' => ''])

<div class="mb-5 w-full">
    <label
        for="{{ $name }}"
        class="mb-2 block text-sm font-semibold text-gray-700"
    >
        {{ $label }}
    </label>

    <input
        type="{{ $type }}"
        id="{{ $name }}"
        name="{{ $name }}"
        value="{{ old($name, $value) }}"
        aria-invalid="{{ $errors->has($name) ? 'true' : 'false' }}"
        {{ $attributes->class([
            'block w-full rounded-lg border bg-white px-4 py-2.5 text-sm text-gray-900 shadow-sm transition placeholder:text-gray-400 focus:outline-none focus:ring-2',
            'border-gray-300 focus:border-blue-500 focus:ring-blue-200' => !$errors->has($name),
            'border-red-400 focus:border-red-500 focus:ring-red-200' => $errors->has($name),
        ]) }}
    >

    @error($name)
        <p class="mt-1.5 text-sm text-red-600" role="alert">
            {{ $message }}
        </p>
    @enderror
</div>
