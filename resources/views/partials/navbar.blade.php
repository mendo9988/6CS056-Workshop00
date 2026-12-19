<nav class="bg-[#432B1D]">
    <a href="{{ url('/') }}" class="text-xl font-bold text-white tracking-tight ">Training Institute</a>

    <div class="flex flex-col md:flex-row justify-end-safe gap-4 lg:px-8 sm:px-6">
        @auth
        <a href="{{ route('students.index') }}"
         class="{{ request()->routeIs('students.*') ? 'active' : ''}}
         px-3 py-2 hover:bg-[#354024] rounded-md
          aria-[current=page]:font-bold aria-[current=page]:text-blue-600 aria-[current=page]:underline">
            Students
        </a>
        <a href="{{ route('courses.index') }}" class="{{ request()->routeIs('courses.*') ? 'active' : '' }}
        px-3 py-2 hover:bg-[#354024] rounded-md
         aria-[current=page]:font-bold aria-[current=page]:text-blue-600 aria-[current=page]:underline">Courses</a>
        
        <form method="post" action="{{ route('logout') }}" style="display: inline;">
            @csrf
            <button type="submit" class="px-3 py-2 hover:bg-[#354024] rounded-md">Log out</button>
        </form>
        @endauth
        @guest
        <a href="{{ route('login') }}" 
        class="px-3 py-2 rounded-md hover:bg-[#354024]
        {{ request()->routeIs('login')?'active': '' }}"
        >Login</a>
        <a href="{{ route('register') }}" 
        class="px-3 py-2 rounded-md hover:bg-[#354024] btn btn-primary btn-sm">Register</a>
        @endguest
    </div>
</nav>