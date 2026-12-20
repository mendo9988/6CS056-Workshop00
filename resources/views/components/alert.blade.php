@props(['type' => 'success'])

@if (session($type))
    <div 
    class=
    "px-9 py-7  rounded-2vw md:rounded-lg
    border-2 bg-[#40916c] 
    text-[#979dac]
    alert-{{ $type }}">
        {{ session($type) }}
    </div>
@endif