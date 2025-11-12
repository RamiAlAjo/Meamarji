<link rel="stylesheet" href="https://fonts.googleapis.com/icon?family=Material+Icons">
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" rel="stylesheet" />

<aside class="left-sidebar sidebar-dark" id="left-sidebar">
    <div class="sidebar" id="sidebar">
        <!-- Application Brand -->
        <div class="app-brand">
            <a href="{{ route('admin.homepage.index') }}" class="text-decoration-none" aria-label="Admin Dashboard">
                <span class="brand-name">Admin Dashboard</span>
            </a>
        </div>

        <!-- Sidebar Menu with Scroll -->
        <div class="sidebar-left" data-simplebar style="height: calc(100% - 60px);">
            <ul class="nav sidebar-inner" id="sidebar-menu">

                <!-- Dashboard -->
                <li class="active">
                    <a class="sidenav-item-link" href="{{ route('admin.homepage.index') }}" data-tooltip="Dashboard">
                        <span class="material-symbols-outlined">dashboard</span>
                        <span class="nav-text">Dashboard</span>
                    </a>
                </li>

                <!-- Homepage Sections -->
                <li class="has-sub">
                    <button class="sidenav-item-link" data-bs-toggle="collapse" data-bs-target="#homepage-sections" aria-expanded="false" aria-controls="homepage-sections" data-tooltip="Homepage">
                        <span class="material-symbols-outlined">home</span>
                        <span class="nav-text">Homepage</span>
                        <span class="material-symbols-outlined caret">expand_more</span>
                    </button>
                    <ul class="collapse sub-menu" id="homepage-sections">
                        <li>
                            <a href="{{ route('admin.hero_slides.index') }}">Hero Slides</a>
                        </li>
                        <li>
                            <a href="{{ route('admin.about_banner_section.index') }}">About Banner</a>
                        </li>
                        <li>
                            <a href="{{ route('admin.about_section.index') }}">About Section</a>
                        </li>
                        <li>
                            <a href="{{ route('admin.our_mission.index') }}">Our Mission & Stats</a>
                        </li>
                    </ul>
                </li>

                <!-- About Us -->
                <li class="has-sub">
                    <button class="sidenav-item-link" data-bs-toggle="collapse" data-bs-target="#about-us" aria-expanded="false" data-tooltip="About Us">
                        <span class="material-symbols-outlined">info</span>
                        <span class="nav-text">About Us</span>
                        <span class="material-symbols-outlined caret">expand_more</span>
                    </button>
                    <ul class="collapse sub-menu" id="about-us">
                        <li>
                            <a href="{{ route('admin.about_us.index') }}">About Content</a>
                        </li>
                    </ul>
                </li>

                <!-- Projects & Services -->
                <li class="has-sub">
                    <button class="sidenav-item-link" data-bs-toggle="collapse" data-bs-target="#projects-services" aria-expanded="false" data-tooltip="Projects & Services">
                        <span class="material-symbols-outlined">construction</span>
                        <span class="nav-text">Projects & Services</span>
                        <span class="material-symbols-outlined caret">expand_more</span>
                    </button>
                    <ul class="collapse sub-menu" id="projects-services">
                        <li>
                            <a href="{{ route('admin.project.index') }}">Projects</a>
                        </li>
                        <li>
                            <a href="{{ route('admin.services.index') }}">Services</a>
                        </li>
                        <li>
                            <a href="{{ route('admin.category.index') }}">Categories</a>
                        </li>
                    </ul>
                </li>

                <!-- Portfolio -->
                <li>
                    <a class="sidenav-item-link" href="{{ route('admin.portfolios.index') }}" data-tooltip="Portfolio">
                        <span class="material-symbols-outlined">work</span>
                        <span class="nav-text">Portfolio</span>
                    </a>
                </li>

                <!-- Clients -->
                <li>
                    <a class="sidenav-item-link" href="{{ route('admin.client.index') }}" data-tooltip="Clients">
                        <span class="material-symbols-outlined">people</span>
                        <span class="nav-text">Clients</span>
                    </a>
                </li>

                <!-- Gallery -->
                <li class="has-sub">
                    <button class="sidenav-item-link" data-bs-toggle="collapse" data-bs-target="#gallery" aria-expanded="false" data-tooltip="Gallery">
                        <span class="material-symbols-outlined">photo_library</span>
                        <span class="nav-text">Gallery</span>
                        <span class="material-symbols-outlined caret">expand_more</span>
                    </button>
                    <ul class="collapse sub-menu" id="gallery">
                        <li>
                            <a href="{{ route('admin.gallery.index') }}">Image Gallery</a>
                        </li>
                        <li>
                            <a href="{{ route('admin.images.index') }}">Images</a>
                        </li>
                        <li>
                            <a href="{{ route('admin.admin.video-albums.index') }}">Video Albums</a>
                        </li>
                        <li>
                            <a href="{{ route('admin.admin.video-gallery.index') }}">Video Gallery</a>
                        </li>
                    </ul>
                </li>

                <!-- Website Settings -->
                <li>
                    <a class="sidenav-item-link" href="{{ route('admin.setting.index') }}" data-tooltip="Settings">
                        <span class="material-symbols-outlined">settings</span>
                        <span class="nav-text">Settings</span>
                    </a>
                </li>

            </ul>
        </div>

        <!-- Sidebar Footer -->
        <div class="sidebar-footer">
            <div class="sidebar-footer-content">
                <ul class="d-flex">
                    <li>
                        <a href="{{ route('admin.homepage.index') }}" data-bs-toggle="tooltip" title="Dashboard" aria-label="Dashboard">
                            <span class="material-symbols-outlined">dashboard</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ url('/') }}" target="_blank" data-bs-toggle="tooltip" title="View Frontend" aria-label="Frontend Home">
                            <span class="material-symbols-outlined">home</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('logout') }}"
                           onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
                           data-bs-toggle="tooltip" title="Logout" aria-label="Logout">
                            <span class="material-symbols-outlined">logout</span>
                        </a>
                        <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                            @csrf
                        </form>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</aside>

<style>
.left-sidebar {
    width: 250px;
    transition: width 0.3s ease;
    background: #1a1a1a;
    color: #fff;
    position: fixed;
    height: 100vh;
    z-index: 1000;
}
.sidebar-left {
    overflow-y: auto;
}
.sidebar-inner {
    padding: 0;
    list-style: none;
    margin: 0;
}
.sidenav-item-link,
.sidenav-item-link button {
    display: flex;
    align-items: center;
    padding: 12px 20px;
    color: #ddd;
    text-decoration: none;
    transition: all 0.2s;
    width: 100%;
    border: none;
    background: none;
    text-align: left;
    font-size: 0.95rem;
}
.sidenav-item-link:hover,
.sidenav-item-link button:hover {
    background: rgba(255,255,255,0.1);
    color: #fff;
}
.sidenav-item-link.active,
.sidenav-item-link[aria-current="page"] {
    background: rgba(255,255,255,0.15);
    color: #fff;
}
.nav-text {
    margin-left: 12px;
    font-weight: 500;
}
.caret {
    margin-left: auto;
    font-size: 1.1rem;
}
.sub-menu {
    padding-left: 0;
    background: rgba(0,0,0,0.3);
    border-left: 3px solid #00b894;
}
.sub-menu li a {
    padding: 10px 20px 10px 50px;
    display: block;
    color: #ccc;
    font-size: 0.9rem;
}
.sub-menu li a:hover {
    color: #fff;
    background: rgba(255,255,255,0.05);
}
.app-brand {
    padding: 15px 20px;
    border-bottom: 1px solid rgba(255,255,255,0.1);
}
.brand-name {
    font-size: 1.3rem;
    font-weight: 700;
    color: #fff;
}
.sidebar-footer {
    position: sticky;
    bottom: 0;
    background: #1a1a1a;
    padding: 15px 20px;
    border-top: 1px solid rgba(255,255,255,0.1);
}
.sidebar-footer-content ul {
    padding: 0;
    margin: 0;
    gap: 15px;
    justify-content: center;
}
.sidebar-footer-content a {
    color: #aaa;
    font-size: 1.3rem;
}
.sidebar-footer-content a:hover {
    color: #fff;
}

/* Responsive */
@media (max-width: 992px) {
    .left-sidebar {
        width: 70px;
    }
    .nav-text, .caret, .brand-name {
        display: none;
    }
    .sidenav-item-link,
    .sidenav-item-link button {
        justify-content: center;
        padding: 15px;
    }
    .sub-menu {
        position: absolute;
        left: 70px;
        top: 0;
        width: 200px;
        background: #222;
        box-shadow: 0 4px 12px rgba(0,0,0,0.3);
        border-radius: 6px;
        display: none;
    }
    .has-sub:hover .sub-menu {
        display: block;
    }
    .sub-menu li a {
        padding: 10px 15px;
    }
    .app-brand {
        padding: 15px;
        text-align: center;
    }
    .app-brand a::before {
        content: "AD";
        font-weight: bold;
        font-size: 1.1rem;
        color: #fff;
    }
}
</style>