@props(['title' => 'Home'])

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{$title}} | Training Institue</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body 
class="
min-h-screen
bg-[#FBF9CA]
bg-[radial-gradient(#d1c89e_3.9px,transparent_3.5px)] [background-size:40px_40px]
h-dvh 
flex flex-col gap-5
">
    @include('partials.navbar')
    <main class="flex-1 w-full  
    sm:px-6 lg:px-8 py-30
    w-full max-w-2xl mx-auto 

    space-y-5
    rounded-md 
    shadow-sm
    text-xl">
        <x-alert />
        {{ $slot }}

    </main>
    @include('partials.footer') 

</body>
</html>
        {{--
        flex-1 — Makes the <main> element grow to fill all leftover vertical space inside the flex flex-col <body>. This is what pushes <x-footer /> to the very bottom of the screen on short pages.
        
        w-full — Sets the width to 100% of the screen so it stretches nicely on small/mobile screens (this is your mobile-first base).
        
        max-w-7xl — Caps the maximum width at 80rem (1280px) on larger screens so your content doesn't stretch awkwardly edge-to-edge on wide monitors.
        
        mx-auto — Sets left and right margins to auto, which centers <main> horizontally once it hits the max-w-7xl limit.
        
        px-4 — Adds horizontal padding (1rem / 16px left and right) on mobile screens so text never touches the edges of the viewport.
        
        sm:px-6 — Increases horizontal padding to 1.5rem (24px) on small screens and up (640px+).
        
        lg:px-8 — Increases horizontal padding to 2rem (32px) on large screens and up (1024px+).
        
        py-6 — Adds vertical padding (1.5rem / 24px top and bottom) so your page content has breathing room away from the navbar and footer.
        --}}