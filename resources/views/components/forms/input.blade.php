@props(['name', 'label'])

<div class="mb-4">
    <label class="block text-gray-700">{{ $label }}</label>
    <input 
        type="text"
        name="{{ $name }}"
        class="border rounded w-full px-3 py-2"
        {{ $attributes }}
    >
    @error($name)
        <p class="text-red-600 text-sm">{{ $message }}</p>
    @enderror
</div>
