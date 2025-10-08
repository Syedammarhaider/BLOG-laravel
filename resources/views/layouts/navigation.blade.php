
<nav class="navbar">
    <div class="container">
        <!-- Logo -->
        <a href="{{ route('home') }}" class="logo">AMMAR<span>Blog</span></a>

        <!-- Nav Links -->
        <div class="nav-links">
            <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">Home</a>
            <a href="{{ route('home') }}#all1">All Blogs</a>
            <a href="{{ route('home') }}#contact1">Contact</a>
            @if (Auth::check())
                @if (Auth::user()->usertype == 'admin')
                    <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">Admin Dashboard</a>
                    <a href="{{ route('admin.addpost') }}" class="{{ request()->routeIs('admin.addpost') ? 'active' : '' }}">Add Post</a>
                    <a href="{{ route('admin.allpost') }}" class="{{ request()->routeIs('admin.allpost') ? 'active' : '' }}">All Posts</a>
                @else
                    <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">Dashboard</a>
                @endif
                <a href="{{ route('profile.edit') }}">Profile</a>
                <form method="POST" action="{{ route('logout') }}" style="display: inline-flex; align-items: center;">
                    @csrf
                    <button type="submit" class="inline-block">Log Out</button>
                </form>
            @else
                <a href="{{ route('login') }}" class="inline-block">Login</a>
                @if (Route::has('register'))
                    <a href="{{ route('register') }}" class="inline-block">Register</a>
                @endif
            @endif
            <button @click="theme = theme === 'dark' ? 'light' : 'dark'; document.documentElement.setAttribute('data-theme', theme); localStorage.setItem('theme', theme); $el.setAttribute('data-state', theme)" class="theme-toggle" :data-state="theme" type="button"></button>
        </div>
    </div>
</nav>
