<nav class="bg-[#432B1D]">
    <div class="flex items-center
    font-3xl
    justify-center px-4 py-2">

        <a href="{{ url('/') }}" class="
    
    text-xl font-bold text-white
     tracking-tight ">
            Training Institute
        </a>
    </div>

    <div class="flex flex-col md:flex-row justify-end-safe gap-4 lg:px-8 sm:px-6">
        @auth
            <a href="{{ route('students.index') }}" class="{{ request()->routeIs('students.*') ? 'active' : ''}}
             text-center
                 mt-4
                bg-[#9CB687]
                py-1 px-2
                rounded-md
                hover:bg-[#7B9268]
             ">
                Students
            </a>
            <a href="{{ route('courses.index') }}" class="{{ request()->routeIs('courses.*') ? 'active' : '' }}
            text-center
                 mt-4
                bg-[#9CB687]
                py-1 px-2
                rounded-md
                hover:bg-[#7B9268]
            ">Courses</a>

            <form method="post" action="{{ route('logout') }}" style="display: inline;">
                @csrf
                <button type="submit" 
                class="
                text-center
                 mt-4
                bg-[#9CB687]
                py-1 px-2
                rounded-md
                hover:bg-[#7B9268]
                ">Log out</button>
            </form>
        @endauth
        @guest
            <div class="py-3">

                <a href="{{ route('login') }}" class="px-3 py-2 rounded-md bg-[#889063] hover:bg-[#354024] 
            {{ request()->routeIs('login') ? 'active' : '' }}">Login</a>
                <a href="{{ route('register') }}" class=" px-1 py-2 rounded-md bg-[#889063] hover:bg-[#354024] ">Register</a>
        @endguest
        </div>
    </div>
</nav>