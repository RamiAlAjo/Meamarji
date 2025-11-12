{{-- ==================== HERO CAROUSEL (Enhanced) ==================== --}}
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

<style>
/* ==============================================================
   HERO CAROUSEL – MAX HEIGHT 500px + KEN BURNS + RTL
   ============================================================== */
.hero-section {
    position: relative;
    overflow: hidden;
    background: #000;
    max-height: 500px; /* ← FIXED MAX HEIGHT */
}

.hero-slide {
    position: relative;
    height: 80vh;
    max-height: 500px; /* ← ENFORCED */
    overflow: hidden;
}

.hero-img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 12s ease-in-out;
    transform: scale(1);
}

/* Ken Burns only on active slide */
.carousel-item.active .hero-img {
    animation: kenBurns 12s ease-in-out infinite alternate;
}

@keyframes kenBurns {
    0% { transform: scale(1) translate(0, 0); }
    100% { transform: scale(1.15) translate(5%, -5%); }
}

/* Gradient Overlay */
.hero-overlay {
    position: absolute;
    inset: 0;
    background: linear-gradient(
        to right,
        rgba(0, 0, 0, 0.7) 0%,
        rgba(0, 0, 0, 0.4) 50%,
        transparent 100%
    );
    z-index: 1;
}

/* RTL Gradient */
[dir="rtl"] .hero-overlay {
    background: linear-gradient(
        to left,
        rgba(0, 0, 0, 0.7) 0%,
        rgba(0, 0, 0, 0.4) 50%,
        transparent 100%
    );
}

/* Hero Text */
.hero-text {
    position: absolute;
    top: 50%;
    transform: translateY(-50%);
    z-index: 2;
    max-width: 600px;
    padding: 0 1.5rem;
    animation: fadeInUp 1s ease-out;
}

[dir="rtl"] .hero-text {
    text-align: right;
}

.hero-text h2 {
    font-size: 2.8rem;
    font-weight: 800;
    line-height: 1.2;
    color: #b6e14e;
    text-shadow: 0 2px 10px rgba(0,0,0,0.5);
    margin-bottom: 1rem;
}

.hero-text h2 small {
    display: block;
    font-size: 1.3rem;
    font-weight: 400;
    color: #ffffff;
    opacity: 0.9;
    margin-top: 0.5rem;
    font-style: italic;
}

.hero-text p {
    font-size: 1rem;
    color: #f0f0f0;
    line-height: 1.6;
    margin-bottom: 1.8rem;
    text-shadow: 0 1px 5px rgba(0,0,0,0.5);
}

/* CTA Button */
.hero-btn {
    background: #b6e14e;
    color: #1a1a1a;
    font-weight: 700;
    padding: 0.75rem 2rem;
    border-radius: 50px;
    text-transform: uppercase;
    letter-spacing: 1px;
    font-size: 0.95rem;
    box-shadow: 0 8px 20px rgba(182, 225, 78, 0.3);
    transition: all 0.3s ease;
    border: none;
}

.hero-btn:hover {
    background: #a0c938;
    transform: translateY(-3px);
    box-shadow: 0 12px 25px rgba(182, 225, 78, 0.4);
    color: #000;
}

/* Custom Indicators */
.carousel-indicators {
    bottom: 1.8rem;
    gap: 0.6rem;
    z-index: 3;
}

.carousel-indicators [data-bs-target] {
    width: 10px;
    height: 10px;
    border-radius: 50%;
    background: rgba(255, 255, 255, 0.4);
    border: 2px solid transparent;
    transition: all 0.4s ease;
    opacity: 0.7;
}

.carousel-indicators .active {
    background: #b6e14e;
    border-color: #fff;
    transform: scale(1.3);
    opacity: 1;
    box-shadow: 0 0 12px rgba(182, 225, 78, 0.6);
}

/* Controls */
.carousel-control-prev,
.carousel-control-next {
    width: 5%;
    opacity: 0;
    transition: opacity 0.3s ease;
}

.hero-section:hover .carousel-control-prev,
.hero-section:hover .carousel-control-next {
    opacity: 0.7;
}

.carousel-control-prev-icon,
.carousel-control-next-icon {
    background: rgba(0, 0, 0, 0.5);
    border-radius: 50%;
    width: 45px;
    height: 45px;
    backdrop-filter: blur(5px);
}

/* Animation */
@keyframes fadeInUp {
    from { opacity: 0; transform: translateY(30px); }
    to   { opacity: 1; transform: translateY(0); }
}

/* ==============================================================
   RESPONSIVE – STILL RESPECTS max-height: 500px
   ============================================================== */
@media (max-width: 992px) {
    .hero-section,
    .hero-slide {
        max-height: 500px;
        height: 70vh;
    }
    .hero-text h2 { font-size: 2.4rem; }
    .hero-text h2 small { font-size: 1.2rem; }
}

@media (max-width: 768px) {
    .hero-section,
    .hero-slide {
        max-height: 500px;
        height: 60vh;
    }
    .hero-text {
        position: static;
        transform: none;
        padding: 1.5rem 1rem;
        text-align: center;
        max-width: 100%;
    }
    .hero-text h2 { font-size: 2rem; }
    .hero-text h2 small { font-size: 1.1rem; }
    .hero-overlay {
        background: linear-gradient(to top, rgba(0,0,0,0.8), transparent 40%) !important;
    }
    .carousel-indicators { bottom: 1rem; }
}

@media (max-width: 576px) {
    .hero-section,
    .hero-slide {
        max-height: 500px;
    }
    .hero-text h2 { font-size: 1.8rem; }
    .hero-btn { 
        padding: 0.65rem 1.6rem; 
        font-size: 0.9rem; 
    }
}
</style>

<section id="heroCarousel" class="carousel slide hero-section" data-bs-ride="carousel" data-bs-interval="6000">
    <div class="carousel-inner">

        @forelse($heroSlides as $index => $slide)
            @php
                $locale = app()->getLocale();
                $trans = fn($en, $ar) => $locale === 'ar' ? ($ar ?? $en ?? '') : ($en ?? $ar ?? '');
                $title = $trans($slide->title_en, $slide->title_ar);
                $subtitle = $trans($slide->subtitle_en, $slide->subtitle_ar);
                $desc = $trans($slide->description_en, $slide->description_ar);
            @endphp

            <div class="carousel-item {{ $loop->first ? 'active' : '' }} hero-slide">
                <img src="{{ asset($slide->image_path) }}"
                     class="d-block w-100 hero-img"
                     alt="{{ strip_tags($title) }}"
                     loading="{{ $loop->first ? 'eager' : 'lazy' }}">

                <div class="hero-overlay"></div>

                <div class="hero-text {{ $locale === 'ar' ? 'end-0 pe-5' : 'start-0 ps-5' }}"
                     dir="{{ $locale === 'ar' ? 'rtl' : 'ltr' }}">
                    <h2>
                        {{ $title }}
                        @if($subtitle)
                            <small>{{ $subtitle }}</small>
                        @endif
                    </h2>

                    @if($desc)
                        <p>{{ Str::limit(strip_tags($desc), 180, '...') }}</p>
                    @endif

                    <a href="{{ route('contact.index') ?? '#' }}" class="btn hero-btn">
                        {{ __('Get Started') }}
                    </a>
                </div>
            </div>

        @empty
            <div class="carousel-item active hero-slide">
                <img src="https://images.unsplash.com/photo-1519389950477-9d5b8e0c8d9e?ixlib=rb-4.0.3&auto=format&fit=crop&w=1950&q=80"
                     class="d-block w-100 hero-img" alt="Welcome">

                <div class="hero-overlay"></div>

                <div class="hero-text start-0 ps-5" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
                    <h2>
                        {{ __('Welcome to Our World') }}
                        <small>{{ __('We build dreams with passion and precision.') }}</small>
                    </h2>
                    <a href="#" class="btn hero-btn">{{ __('Get Started') }}</a>
                </div>
            </div>
        @endforelse
    </div>

    <!-- Indicators -->
    @if($heroSlides->count() > 1)
        <div class="carousel-indicators">
            @foreach($heroSlides as $index => $slide)
                <button type="button"
                        data-bs-target="#heroCarousel"
                        data-bs-slide-to="{{ $index }}"
                        class="{{ $loop->first ? 'active' : '' }}"
                        aria-label="Slide {{ $index + 1 }}"></button>
            @endforeach
        </div>
    @endif

    <!-- Controls -->
    @if($heroSlides->count() > 1)
        <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Previous</span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Next</span>
        </button>
    @endif
</section>

{{-- Optional: Add Bootstrap JS for carousel --}}
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>