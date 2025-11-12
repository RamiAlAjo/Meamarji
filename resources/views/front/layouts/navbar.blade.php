<style>
    /* ==============================================================
       NAVBAR – CENTERED + LANGUAGE SWITCHER + RTL SUPPORT
       ============================================================== */
    .navbar-custom {
        background-color: #fff;
        box-shadow: 0 2px 10px rgba(0,0,0,0.08);
        padding: 1rem 0;
        transition: all 0.3s ease;
    }

    .navbar-brand {
        font-weight: 600;
        color: #333 !important;
        text-decoration: none;
    }

    .logo-img {
        width: 150px;
        height: auto;
        margin-right: 10px;
    }

    /* Center the nav links */
    .navbar-nav {
        flex: 1;
        justify-content: center;
    }

    .nav-link {
        color: #777 !important;
        font-weight: 500;
        font-size: 1.3rem;
        padding: 0.5rem 1rem !important;
        transition: color 0.3s ease;
    }

    .nav-link:hover,
    .nav-link.active {
        color: #a6ce39 !important;
    }

    /* Language Switcher - Always on the far right */
    .lang-switcher {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-left: 20px;
        padding: 0 10px;
    }

    .lang-flag {
        width: 34px;
        height: 34px;
        border-radius: 50%;
        object-fit: cover;
        border: 2px solid transparent;
        box-shadow: 0 2px 8px rgba(0,0,0,0.2);
        transition: all 0.3s ease;
    }

    .lang-flag:hover {
        transform: scale(1.15);
        border-color: #a6ce39;
    }

    .lang-flag.active {
        border-color: #a6ce39;
        box-shadow: 0 0 0 4px rgba(166, 206, 57, 0.3);
        transform: scale(1.1);
    }

    /* RTL Support */
    [dir="rtl"] .navbar-nav {
        flex-direction: row-reverse;
    }

    [dir="rtl"] .lang-switcher {
        margin-left: 0;
        margin-right: 20px;
    }

    [dir="rtl"] .navbar-brand .logo-img {
        margin-right: 0;
        margin-left: 10px;
    }

    /* Mobile */
    @media (max-width: 992px) {
        .navbar-nav {
            text-align: center;
        }
        .lang-switcher {
            justify-content: center;
            margin: 1rem 0;
        }
        [dir="rtl"] .lang-switcher {
            margin-right: 0;
        }
    }

    @media (max-width: 576px) {
        .lang-flag {
            width: 30px;
            height: 30px;
        }
    }
    .nav-link {
    font-size: 1.3rem !important;
    font-weight: 500 !important;
}
</style>

{{-- NAVBAR WITH CENTERED LINKS, RTL & LANGUAGE SWITCHER --}}
<nav class="navbar navbar-expand-lg navbar-custom" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
    <div class="container position-relative">

        {{-- Logo --}}
        <a class="navbar-brand d-flex align-items-center" href="{{ route('home') }}">
            <img src="Logo-Mamrji-removebg.png"
                 alt="Logo"
                 class="logo-img">
        </a>

        {{-- Toggler --}}
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
                aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        {{-- Collapsible Menu + Language Switcher --}}
        <div class="collapse navbar-collapse" id="navbarNav">
            
            {{-- Centered Navigation Links --}}
            <ul class="navbar-nav mx-auto">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}"
                       href="{{ route('home') }}">
                        {{ __('Home') }}
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('about.index') ? 'active' : '' }}"
                       href="{{ route('about.index') }}">
                        {{ __('About Us') }}
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('project.index') ? 'active' : '' }}"
                       href="{{ route('project.index') }}">
                        {{ __('Project') }}
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('client.index') }}">
                        {{ __('Our Clients') }}
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('portfolios.index') }}">
                        {{ __('Portfolio') }}
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('media.index') ? 'active' : '' }}"
                       href="{{ route('media.index') }}">
                        {{ __('Media') }}
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('contact.index') ? 'active' : '' }}"
                       href="{{ route('contact.index') }}">
                        {{ __('Contact Us') }}
                    </a>
                </li>
            </ul>

            {{-- Language Switcher (Far Right) --}}
            <div class="lang-switcher">
                <a href="{{ route('change.language', 'en') }}" class="d-block">
                    <img src="https://flagcdn.com/w80/gb.png"
                         srcset="https://flagcdn.com/w160/gb.png 2x"
                         alt="English"
                         class="lang-flag {{ app()->getLocale() === 'en' ? 'active' : '' }}"
                         title="English">
                </a>
                <a href="{{ route('change.language', 'ar') }}" class="d-block">
                    <img src="https://flagcdn.com/w80/jo.png"
                         srcset="https://flagcdn.com/w160/jo.png 2x"
                         alt="العربية"
                         class="lang-flag {{ app()->getLocale() === 'ar' ? 'active' : '' }}"
                         title="العربية">
                </a>
            </div>
        </div>
    </div>
</nav>