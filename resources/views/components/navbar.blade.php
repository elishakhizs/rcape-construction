
<header class="site-header" id="siteHeader">
    <nav class="floating-nav">

        <a href="{{ route('home') }}" class="brand">
            <span class="brand-mark">R</span>

            <span class="brand-name">
                RCAPE
                <small>CONSTRUCTION</small>
            </span>
        </a>

        <div class="nav-links" id="navLinks">
            <a href="{{ route('home') }}"
            class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}">
                Home
            </a>

            <a href="{{ route('services') }}"
            class="nav-link {{ request()->routeIs('services') ? 'active' : '' }}">
                Services
            </a>

            <a href="{{ route('contact') }}"
            class="nav-link {{ request()->routeIs('contact') ? 'active' : '' }}">
                Contact
            </a>
        </div>

        <a href="{{ route('contact') }}" class="nav-cta">
            Discuss Your Project <span>↗</span>
        </a>

        <button class="menu-toggle"
                id="menuToggle"
                aria-label="Toggle navigation"
                aria-expanded="false">
            <span></span>
            <span></span>
        </button>

    </nav>
</header>
