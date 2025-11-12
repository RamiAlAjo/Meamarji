@extends('front.layouts.app')
@section('content')

    <style>
        :root {
            --green: #a6ce39;
            --green-dark: #8fb32f;
            --green-light: #d5e96d;
        }

        body { font-family: 'Poppins', sans-serif; }

        .section-title {
            font-style: italic;
            font-weight: 600;
            color: #444;
        }

        .hover-lift {
            transition: transform .3s ease, box-shadow .3s ease;
        }
        .hover-lift:hover {
            transform: translateY(-8px);
            box-shadow: 0 12px 25px rgba(0,0,0,.15) !important;
        }

        /* Project Card */
        .project-card .overlay {
            opacity: 0;
            transition: opacity .4s;
            background: linear-gradient(180deg, transparent 40%, rgba(0,0,0,.85));
        }
        .project-card:hover .overlay { opacity: 1; }
        .project-card img { transition: transform .5s; }
        .project-card:hover img { transform: scale(1.05); }

        /* Service Card */
        .service-card { transition: all .3s; }
        .service-card:hover { border-color: var(--green) !important; }

        /* Gallery */
        .gallery-card {
            position: relative;
            height: 280px;
            overflow: hidden;
            border-radius: 16px;
            box-shadow: 0 4px 15px rgba(0,0,0,.1);
            cursor: pointer;
        }
        .gallery-card img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform .5s;
        }
        .gallery-card:hover img { transform: scale(1.1); }
        .album-overlay {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            background: rgba(0,0,0,.75);
            color: #fff;
            padding: 16px;
            text-align: center;
            opacity: 0;
            transition: opacity .3s;
        }
        .gallery-card:hover .album-overlay { opacity: 1; }
        .album-title { margin: 0; font-size: 1rem; font-weight: 500; }

        .gallery-grid .gallery-item:nth-child(-n+2) .gallery-card { height: 340px; }
        @media (max-width: 992px) {
            .gallery-card { height: 220px !important; }
            .gallery-grid .gallery-item:nth-child(-n+2) .gallery-card { height: 260px !important; }
        }
        @media (max-width: 768px) {
            .gallery-card { height: 200px !important; }
            .gallery-grid .gallery-item:nth-child(-n+2) .gallery-card { height: 220px !important; }
        }

        /* Modal */
        .modal {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,.9);
            backdrop-filter: blur(8px);
            z-index: 9999;
            align-items: center;
            justify-content: center;
            padding: 1rem;
        }
        .modal.show { display: flex; animation: fadeIn .3s; }
        @keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }
        .modal-inner {
            background: #fff;
            border-radius: 16px;
            width: 90%;
            max-width: 960px;
            padding: 20px;
            position: relative;
            box-shadow: 0 20px 50px rgba(0,0,0,.3);
            animation: scaleIn .3s;
        }
        @keyframes scaleIn { from { transform: scale(.95); opacity: 0; } to { transform: scale(1); opacity: 1; } }
        .close {
            position: absolute;
            top: 12px;
            right: 18px;
            font-size: 32px;
            background: none;
            border: none;
            color: #666;
            cursor: pointer;
        }
        .close:hover { color: #f44336; }

        .swiper img { max-height: 65vh; width: auto; margin: auto; display: block; border-radius: 8px; }
        .swiper-button-prev, .swiper-button-next {
            width: 44px; height: 44px; background: rgba(255,255,255,.9); border-radius: 50%;
            box-shadow: 0 2px 10px rgba(0,0,0,.2);
        }
        .swiper-button-prev:after, .swiper-button-next:after { font-size: 18px; color: var(--green); }
        .swiper-pagination-bullet-active { background: var(--green); }

        .modal-caption { margin-top: 12px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px; color: #333; }
        .image-name { flex: 1; font-weight: 500; color: #8b3a2b; }
        .download-btn { background: #8b3a2b; color: #fff; padding: 8px 16px; border-radius: 8px; text-decoration: none; font-size: .9rem; }
        .download-btn:hover { background: #72301f; }

        .myGalleryThumbs .swiper-slide { width: 80px; height: 80px; opacity: .5; cursor: pointer; border: 2px solid transparent; border-radius: 5px; overflow: hidden; }
        .myGalleryThumbs .swiper-slide-thumb-active, .myGalleryThumbs .swiper-slide:hover { opacity: 1; border-color: #8b3a2b; }

        /* Contact */
        .contact-form input, .contact-form textarea {
            border: 1px solid #ddd;
            border-radius: 50px;
            padding: 14px 20px;
            font-size: 14px;
            transition: all .3s;
        }
        .contact-form textarea { border-radius: 16px; }
        .contact-form input:focus, .contact-form textarea:focus {
            outline: none;
            border-color: var(--green);
            box-shadow: 0 0 0 3px rgba(166,206,57,.2);
        }
        .contact-form button {
            background: var(--green);
            color: white;
            border: none;
            padding: 15px;
            font-weight: 600;
            border-radius: 50px;
            transition: all .3s;
        }
        .contact-form button:hover {
            background: var(--green-dark);
            transform: translateY(-2px);
        }
    </style>
</head>
<body>

{{-- ==================== ABOUT SECTION ==================== --}}
<section class="about-section py-5 bg-white">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-7">
                @if($about?->title)
                    <h4 class="fw-semibold fst-italic mb-3 text-success">{{ $about->title }}</h4>
                @endif
                @if($about?->description)
                    <div class="text-muted lh-lg fs-6">{!! nl2br(e($about->description)) !!}</div>
                @endif
                @if($about?->link_url && $about?->link_text)
                    <div class="mt-4">
                        <a href="{{ $about->link_url }}" class="btn btn-outline-success rounded-pill px-4 py-2 fw-semibold hover-lift">
                            {{ $about->link_text }} <i class="bi bi-arrow-right ms-2"></i>
                        </a>
                    </div>
                @endif
            </div>
            <div class="col-lg-5 text-center">
                <div class="about-image position-relative d-inline-block p-2 bg-white rounded-4 shadow-lg">
                    @if($about?->image)
                        <img src="{{ asset('/' . $about->image) }}" alt="{{ $about->title }}"
                             class="img-fluid rounded-4" style="max-height: 420px; object-fit: cover;" loading="lazy">
                    @else
                        <div class="bg-light border rounded-4 d-flex align-items-center justify-content-center" style="height: 380px;">
                            <small class="text-muted">{{ __('No image') }}</small>
                        </div>
                    @endif
                    <div class="position-absolute top-0 start-0 w-100 h-100 border border-4 border-success rounded-4 opacity-10"></div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ==================== PROJECTS SECTION ==================== --}}
<section class="projects-section py-5 bg-light">
    <div class="container">
        <h3 class="section-title text-center mb-5"><em>{{ __('Our Projects') }}</em></h3>
        @if($projects->isEmpty())
            <p class="text-center text-muted py-5">{{ __('No projects available yet.') }}</p>
        @else
            <div class="swiper projectsSwiper">
                <div class="swiper-wrapper">
                    @foreach($projects as $project)
                        <div class="swiper-slide">
                            <div class="project-card position-relative overflow-hidden rounded-4 shadow-sm h-100 d-flex flex-column">
                                <div class="position-relative overflow-hidden flex-grow-1">
                                    <img src="{{ $project->thumbnail ? asset($project->thumbnail) : 'https://via.placeholder.com/600x400/cccccc/999999?text=No+Image' }}"
                                         alt="{{ $project->image_alt ?? $project->title }}"
                                         class="img-fluid w-100 h-100" style="object-fit: cover;" loading="lazy">
                                    <div class="overlay position-absolute top-0 start-0 w-100 h-100 d-flex flex-column justify-content-end p-4">
                                        <h5 class="text-white mb-2">{{ $project->title }}</h5>
                                        @if($project->short_description)
                                            <p class="text-light small mb-3">{!! Str::limit(strip_tags($project->short_description), 80) !!}</p>
                                        @endif
                                        <a href="{{ route('project.index', $project->slug) }}"
                                           class="btn btn-sm btn-success rounded-pill px-3 hover-lift">{{ __('View More') }}</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
                <div class="swiper-button-next text-success"></div>
                <div class="swiper-button-prev text-success"></div>
                <div class="swiper-pagination"></div>
            </div>
        @endif
    </div>
</section>

{{-- ==================== SERVICES SECTION ==================== --}}
<section class="services-section py-5 bg-white">
    <div class="container">
        <h3 class="section-title text-center mb-5"><em>{{ __('Our Services') }}</em></h3>
        @if($services->isEmpty())
            <p class="text-center text-muted py-5">{{ __('No services available.') }}</p>
        @else
            <div class="swiper servicesSwiper">
                <div class="swiper-wrapper">
                    @foreach($services as $index => $service)
                        <div class="swiper-slide">
                            <div class="service-card text-center p-4 h-100 position-relative rounded-4 shadow-sm {{ $service->is_active ? 'border border-success border-2' : 'border' }} hover-lift">
                                <div class="icon mb-3 {{ $service->is_active ? 'text-success' : 'text-muted' }}">
                                    <i class="bi {{ $service->icon }} fs-1"></i>
                                </div>
                                <h6 class="fw-bold {{ $service->is_active ? 'text-success' : 'text-dark' }}">{{ $service->title }}</h6>
                                <p class="small text-muted mt-2">{!! nl2br(e($service->description)) !!}</p>
                                <span class="position-absolute bottom-0 end-0 m-3 fs-4 fw-bold {{ $service->is_active ? 'text-success' : 'text-muted' }}">
                                    {{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}
                                </span>
                            </div>
                        </div>
                    @endforeach
                </div>
                <div class="swiper-button-next text-success"></div>
                <div class="swiper-button-prev text-success"></div>
                <div class="swiper-pagination"></div>
            </div>
        @endif
    </div>
</section>

{{-- ==================== IMAGE GALLERY SECTION ==================== --}}
<section class="gallery-section py-5 bg-light">
    <div class="container">
        <h2 class="text-success fw-bold fs-3 mb-5 text-center">{{ __('Image Gallery') }}</h2>
        @if($albums->isEmpty())
            <p class="text-center text-muted">{{ __('gallery.no_albums') }}</p>
        @else
            <div class="gallery-grid">
                @php
                    $displayAlbums = $albums->take(5);
                    $paddedAlbums  = $displayAlbums->pad(5, null);
                @endphp
                <div class="row g-3 g-md-4 mb-3 mb-md-4">
                    <div class="col-lg-9 gallery-item">
                        @if($paddedAlbums[0])
                            @php $album = $paddedAlbums[0]; $name = app()->getLocale() === 'ar' ? ($album->album_name_ar ?? $album->album_name_en) : $album->album_name_en; @endphp
                            <div class="gallery-card clickable-album" data-album-id="{{ $album->id }}">
                                <img src="{{ asset($album->cover_image) }}" alt="{{ $name }}" class="w-100 h-100">
                                <div class="album-overlay"><h5 class="album-title">{{ $name }}</h5></div>
                            </div>
                        @endif
                    </div>
                    <div class="col-lg-3 gallery-item">
                        @if($paddedAlbums[1])
                            @php $album = $paddedAlbums[1]; $name = app()->getLocale() === 'ar' ? ($album->album_name_ar ?? $album->album_name_en) : $album->album_name_en; @endphp
                            <div class="gallery-card clickable-album" data-album-id="{{ $album->id }}">
                                <img src="{{ asset($album->cover_image) }}" alt="{{ $name }}" class="w-100 h-100">
                                <div class="album-overlay"><h5 class="album-title">{{ $name }}</h5></div>
                            </div>
                        @endif
                    </div>
                </div>
                <div class="row g-3 g-md-4">
                    @foreach([2,3,4] as $i)
                        <div class="col-md-4 gallery-item">
                            @if(isset($paddedAlbums[$i]) && $paddedAlbums[$i])
                                @php $album = $paddedAlbums[$i]; $name = app()->getLocale() === 'ar' ? ($album->album_name_ar ?? $album->album_name_en) : $album->album_name_en; @endphp
                                <div class="gallery-card clickable-album" data-album-id="{{ $album->id }}">
                                    <img src="{{ asset($album->cover_image) }}" alt="{{ $name }}" class="w-100 h-100">
                                    <div class="album-overlay"><h5 class="album-title">{{ $name }}</h5></div>
                                </div>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</section>

{{-- ==================== IMAGE LIGHTBOX MODAL ==================== --}}
<div id="galleryModal" class="modal" aria-hidden="true" role="dialog">
    <div class="modal-inner" role="document">
        <button class="close" aria-label="Close">×</button>
        <div class="modal-header"><h3 id="modalAlbumTitle"></h3></div>
        <div class="swiper myGallerySwiper">
            <div class="swiper-wrapper" id="swiperWrapper"></div>
            <div class="swiper-button-prev"></div>
            <div class="swiper-button-next"></div>
            <div class="swiper-pagination"></div>
        </div>
        <div class="modal-caption">
            <div id="caption" class="image-name"></div>
            <div id="imageCounter"></div>
            <a id="downloadBtn" class="download-btn" download>Download</a>
        </div>
        <div class="swiper myGalleryThumbs mt-3">
            <div class="swiper-wrapper" id="thumbsWrapper"></div>
        </div>
    </div>
</div>

{{-- ==================== CONTACT SECTION (WITH MAP, NO PHONE/EMAIL) ==================== --}}
<section class="contact-section py-5 bg-white">
    <div class="container">
        <div class="row g-5">

            {{-- LEFT: Address + Leaflet Map --}}
            <div class="col-lg-5">

                <h2 class="fw-bold text-success mb-4">{{ __('Get in Touch') }}</h2>
                <p class="text-muted mb-4">
                    {{ __('We\'d love to hear from you. Send us a message and we\'ll respond as soon as possible.') }}
                </p>

                @php
                    // Use global $globalsettings
                    $primary  = $globalsettings?->primary_location;
                    $address  = $primary['address'] ?? ($globalsettings?->address ?? 'Amman, Jordan');
                    $lat      = $primary['lat']  ?? 31.956578;
                    $lng      = $primary['lng']  ?? 35.889234;
                    $locName  = $primary['name'] ?? __('Our Office');

                    // Escape for JS
                    $jsAddress = htmlspecialchars($address, ENT_QUOTES, 'UTF-8');
                @endphp

                <div class="d-flex align-items-center mb-4">
                    <div class="bg-success-subtle text-success rounded-circle p-3 me-3">
                        <i class="bi bi-geo-alt-fill fs-4"></i>
                    </div>
                    <div>
                        <strong>{{ __('Address') }}</strong><br>
                        <span class="text-muted">{!! nl2br(e($address)) !!}</span>
                    </div>
                </div>

                {{-- Leaflet Map Container --}}
                <div id="homepage-contact-map" class="rounded-4 overflow-hidden shadow-sm mt-4" style="height: 280px;"></div>
            </div>

            {{-- RIGHT: Contact Form --}}
            <div class="col-lg-7">
                <form action="{{ route('contact.store') ?? '#' }}" method="POST" 
                      class="contact-form p-4 bg-light rounded-4 shadow-sm needs-validation" novalidate>
                    @csrf

                    <div class="mb-3">
                        <input type="text" name="name" class="form-control" 
                               placeholder="{{ __('Your Name') }}" required>
                        <div class="invalid-feedback">{{ __('Please enter your name.') }}</div>
                    </div>

                    <div class="mb-3">
                        <input type="email" name="email" class="form-control" 
                               placeholder="{{ __('Your Email') }}" required>
                        <div class="invalid-feedback">{{ __('Please enter a valid email.') }}</div>
                    </div>

                    <div class="mb-3">
                        <textarea name="message" class="form-control" rows="5" 
                                  placeholder="{{ __('Your Message') }}" required></textarea>
                        <div class="invalid-feedback">{{ __('Please write a message.') }}</div>
                    </div>

                    <button type="submit" class="btn btn-success w-100 hover-lift">
                        {{ __('Send Message') }} <i class="bi bi-send ms-2"></i>
                    </button>
                </form>
            </div>
        </div>
    </div>
</section>

{{-- Leaflet CSS & JS --}}
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {
    // Map coordinates from PHP
    const lat = {{ $lat }};
    const lng = {{ $lng }};
    const address = `{{ $jsAddress }}`;

    // Initialize map
    const map = L.map('homepage-contact-map').setView([lat, lng], 16);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
    }).addTo(map);

    // Custom pulsing marker
    const icon = L.divIcon({
        className: 'custom-marker-icon',
        html: '<i class="bi bi-geo-alt-fill"></i>',
        iconSize: [36, 36],
        iconAnchor: [18, 36],
        popupAnchor: [0, -36]
    });

    const marker = L.marker([lat, lng], { icon }).addTo(map);

    marker.bindPopup(`
        <div style="text-align:center; font-family:inherit;">
            <strong style="color:#198754; font-size:1.1rem;">{{ $locName }}</strong><br>
            <small>${address.replace(/\n/g, '<br>')}</small>
        </div>
    `).openPopup();

    // Responsive resize
    window.addEventListener('resize', () => map.invalidateSize());

    // Bootstrap form validation
    (() => {
        'use strict';
        const forms = document.querySelectorAll('.needs-validation');
        Array.from(forms).forEach(form => {
            form.addEventListener('submit', e => {
                if (!form.checkValidity()) {
                    e.preventDefault();
                    e.stopPropagation();
                }
                form.classList.add('was-validated');
            }, false);
        });
    })();
});
</script>

<style>
/* Pulsing Marker */
.custom-marker-icon {
    background: #198754;
    border: 3px solid #fff;
    border-radius: 50%;
    width: 36px;
    height: 36px;
    display: flex;
    align-items: center;
    justify-content: center;
    box-shadow: 0 4px 12px rgba(25,135,84,0.4);
    animation: pulse 2s infinite;
}
.custom-marker-icon i { color: white; font-size: 1rem; }

@keyframes pulse {
    0% { box-shadow: 0 0 0 0 rgba(25,135,84,0.7); }
    70% { box-shadow: 0 0 0 15px rgba(25,135,84,0); }
    100% { box-shadow: 0 0 0 0 rgba(25,135,84,0); }
}

/* Button Hover Lift */
.hover-lift {
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}
.hover-lift:hover {
    transform: translateY(-4px);
    box-shadow: 0 10px 20px rgba(25,135,84,0.2);
}
</style>


<script>
document.addEventListener('DOMContentLoaded', function () {
    // Projects Swiper
    new Swiper('.projectsSwiper', {
        loop: true,
        slidesPerView: 1,
        spaceBetween: 20,
        navigation: { nextEl: '.swiper-button-next', prevEl: '.swiper-button-prev' },
        pagination: { el: '.swiper-pagination', clickable: true },
        breakpoints: { 768: { slidesPerView: 2 }, 992: { slidesPerView: 3 } }
    });

    // Services Swiper
    new Swiper('.servicesSwiper', {
        loop: true,
        slidesPerView: 1,
        spaceBetween: 20,
        navigation: { nextEl: '.swiper-button-next', prevEl: '.swiper-button-prev' },
        pagination: { el: '.swiper-pagination', clickable: true },
        breakpoints: { 576: { slidesPerView: 2 }, 768: { slidesPerView: 3 }, 992: { slidesPerView: 4 } }
    });

    // === IMAGE GALLERY LIGHTBOX ===
    const albumsData = {!! json_encode(
        $albums->mapWithKeys(fn($a) => [$a->id => $a->gallery->map(fn($i) => [
            'src' => asset($i->image),
            'alt' => app()->getLocale() === 'ar' ? ($i->title_ar ?? $i->title_en ?? $i->alt) : ($i->title_en ?? $i->alt),
            'title' => app()->getLocale() === 'ar' ? ($i->title_ar ?? $i->title_en) : $i->title_en,
        ])->toArray()])->toArray()
    ) !!};

    const albumNames = {!! json_encode(
        $albums->mapWithKeys(fn($a) => [$a->id => app()->getLocale() === 'ar' ? ($a->album_name_ar ?? $a->album_name_en) : $a->album_name_en])->toArray()
    ) !!};

    const imageModal = document.getElementById('galleryModal');
    const wrapper = document.getElementById('swiperWrapper');
    const thumbsWrapper = document.getElementById('thumbsWrapper');
    const caption = document.getElementById('caption');
    const counter = document.getElementById('imageCounter');
    const downloadBtn = document.getElementById('downloadBtn');
    let mainSwiper = null, thumbsSwiper = null;

    function openImageAlbum(albumId, startIndex = 0) {
        const images = albumsData[albumId] || [];
        if (!images.length) return;

        document.getElementById('modalAlbumTitle').textContent = albumNames[albumId] || 'Gallery';
        wrapper.innerHTML = thumbsWrapper.innerHTML = '';

        images.forEach(img => {
            const slide = `<div class="swiper-slide"><img src="${img.src}" alt="${img.alt}" loading="lazy"></div>`;
            wrapper.insertAdjacentHTML('beforeend', slide);
            thumbsWrapper.insertAdjacentHTML('beforeend', slide);
        });

        if (mainSwiper) mainSwiper.destroy(true, true);
        if (thumbsSwiper) thumbsSwiper.destroy(true, true);

        thumbsSwiper = new Swiper('.myGalleryThumbs', {
            spaceBetween: 10,
            slidesPerView: 'auto',
            watchSlidesProgress: true,
            breakpoints: { 576: { slidesPerView: 5 }, 768: { slidesPerView: 7 }, 992: { slidesPerView: 9 } }
        });

        mainSwiper = new Swiper('.myGallerySwiper', {
            loop: images.length > 1,
            navigation: { nextEl: '.swiper-button-next', prevEl: '.swiper-button-prev' },
            pagination: { el: '.swiper-pagination', clickable: true },
            thumbs: { swiper: thumbsSwiper },
            initialSlide: startIndex,
            on: {
                slideChange: function () {
                    const i = this.realIndex % images.length;
                    const img = images[i];
                    caption.textContent = img.title || img.alt;
                    counter.textContent = `${i + 1} / ${images.length}`;
                    downloadBtn.href = img.src;
                }
            }
        });

        const first = images[startIndex];
        caption.textContent = first.title || first.alt;
        counter.textContent = `${startIndex + 1} / ${images.length}`;
        downloadBtn.href = first.src;

        imageModal.classList.add('show');
    }

    function closeModal() {
        imageModal.classList.remove('show');
        if (mainSwiper) mainSwiper.slideTo(0);
    }

    document.querySelectorAll('.clickable-album').forEach(card =>
        card.addEventListener('click', () => openImageAlbum(card.dataset.albumId))
    );

    document.querySelectorAll('#galleryModal .close, #galleryModal').forEach(el =>
        el.addEventListener('click', e => e.target === el && closeModal())
    );

    window.addEventListener('keydown', e => {
        if (e.key === 'Escape') closeModal();
        if (mainSwiper && imageModal.classList.contains('show')) {
            if (e.key === 'ArrowRight') mainSwiper.slideNext();
            if (e.key === 'ArrowLeft') mainSwiper.slidePrev();
        }
    });
});
</script>
@endsection
