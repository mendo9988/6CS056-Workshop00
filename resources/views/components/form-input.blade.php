@props(['name', 'label', 'type' => 'text', 'value' => ''])

<div class="
flex flex-col">
    <div 
    class="flex flex-col
    py-2
    ">
        <label for="{{ $name }}">{{ $label }}</label>
        <input type="{{ $type }}" id="{{ $name }}" name="{{ $name }}" value="{{ old($name, $value) }}" {{ $attributes }}
        class="
        text-[#001233]
        px-1 py-1
        w-full
        border-2 border-gray-300
        focus:border-blue-500
        focus:ring-2
        rounded-md
        bg-white">
        @error($name)
            <p class="
            py-3
            text-[#ffc8dd] bg-[#2c1320]
            w-3xs
            rounded-md"> {{ $message }}</p>
        @enderror
    </div>

</div>