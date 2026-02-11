<nav>
    <div class="nav-container">
        <a href="{{ url('/') }}" class="logo">
            <svg class="logo-icon" viewBox="0 0 32 32" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M6 6C6 3.79086 7.79086 2 10 2H20L28 10V28C28 30.2091 26.2091 32 24 32H10C7.79086 32 6 30.2091 6 28V6Z" fill="var(--primary-color)"/>
                
                <path d="M20 2V8C20 9.10457 20.8954 10 22 10H28L20 2Z" fill="var(--primary-hover)"/>
                
                <rect x="10" y="14" width="12" height="2" rx="1" fill="white" fill-opacity="0.9"/>
                <rect x="10" y="19" width="12" height="2" rx="1" fill="white" fill-opacity="0.9"/>
                <rect x="10" y="24" width="8" height="2" rx="1" fill="white" fill-opacity="0.9"/>
            </svg>
            <span>{{ config('app.name') }}</span>
        </a>

        <div style="display: flex; align-items: center; gap: 15px;">
            <ul id="navMenu">
                <li>
                    <a href="{{ url('/') }}" class="{{ request()->is('/') ? 'active' : '' }}">Home</a>
                </li>

                <li>
                    <a href="{{ route('features') }}" class="{{ request()->routeIs('features') ? 'active' : '' }}">Features</a>
                </li>

                <li>
                    <a href="{{ route('templates') }}" class="{{ request()->routeIs('templates') ? 'active' : '' }}">Templates</a>
                </li>

                <li>
                    <a href="{{ route('pricing') }}" class="{{ request()->routeIs('pricing') ? 'active' : '' }}">Pricing</a>
                </li>

                @auth
                    <li>
                        <a href="{{ url('/dashboard') }}" class="{{ request()->is('dashboard*') ? 'active' : '' }}">Dashboard</a>
                    </li>
                @else
                    <li>
                        <a href="{{ route('login') }}" class="{{ request()->routeIs('login') ? 'active' : '' }}">Login</a>
                    </li>

                    <li>
                        <a href="{{ route('register') }}" class="btn-register {{ request()->routeIs('register') ? 'active' : '' }}">Register Now →</a>
                    </li>
                @endauth
            </ul>

            <button class="theme-toggle-btn" id="themeToggle" title="Ganti Tema">
                <i class="fas fa-moon"></i>
            </button>

            <div class="mobile-menu-toggle" onclick="toggleMobileMenu()">
                <span></span>
                <span></span>
                <span></span>
            </div>
        </div>
    </div>
</nav>