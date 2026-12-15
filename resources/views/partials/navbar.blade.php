<nav class="navbar">
    <a href="{{ url('/') }}" class="brand">Training Institute</a>

    <div>
        @auth
        <a href="{{ route('students.index') }}" class="{{ request()->routeIs('students.*') ? 'active' : ''}}">
            Students
        </a>
        <a href="{{ route('courses.index') }}" class="{{ request()->routeIs('courses.*') ? 'active' : '' }}">Courses</a>
        
        <form method="post" action="{{ route('logout') }}" style="display: inline;">
            @csrf
            <button type="submit">Log out</button>
        </form>
        @endauth
        @guest
        <a href="{{ route('login') }}" class="{{ request()->routeIs('login')?'active': '' }}">Login</a>
        <a href="{{ route('register') }}" class="btn btn-primary btn-sm">Register</a>
        @endguest
    </div>
</nav>