@props(['name', 'label', 'value' => ''])

<div class="flex flex-col">
    <label for="{{ $name }}">{{ $label }}</label>
    <textarea name="{{ $name }}" id="{{ $name }}" {{ $attributes }}
    class="text-[#001233]
        px-1 py-1
        w-full
        border-2 border-gray-300
        focus:border-blue-500
        focus:ring-2
        rounded-md
        bg-white">
        {{ old($name, $value) }}
    </textarea>
    @error($name)
        <p class="error">{{ $message }}</p>
    @enderror
</div>