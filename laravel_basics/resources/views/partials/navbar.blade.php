<nav class="navbar" x-data="{ open: false }">
    <div class="nav-container">
        <a href="{{ route('home') }}" class="brand">Laravel Basics</a>

        <button class="menu-toggle"
                @click="open = !open"
                :aria-expanded="open.toString()"
                aria-label="Toggle navigation">
            ☰
        </button>

        <div class="nav-links" :class="{ 'show': open }">
            <a href="{{ route('home') }}">Home</a>
            <a href="{{ route('about') }}">About</a>
            <a href="{{ route('services') }}">Services</a>
            <a href="{{ route('contact') }}">Contact</a>
        </div>
    </div>
</nav>