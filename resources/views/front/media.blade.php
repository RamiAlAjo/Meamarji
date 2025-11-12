{{-- resources/views/front/media.blade.php --}}
@extends('front.layouts.app')

@section('content')

@php
    $locale = app()->getLocale();
    $isArabic = $locale === 'ar';
    $dir = $isArabic ? 'rtl' : 'ltr';
@endphp


{{-- ==================== IMAGE GALLERY ==================== --}}
<section class="gallery-section py-6 bg-white" dir="{{ $dir }}">
    <div class="container">
        <h2 class="text-success fw-bold display-5 mb-5 text-center position-relative" data-aos="fade-up">
            {{ __("Image Gallery") }}
            <span class="underline-green"></span>
        </h2>

        @if($albums->isEmpty())
            <p class="text-center text-muted fs-4">{{ __("gallery.no_albums") }}</p>
        @else
            <div class="gallery-grid">
                @php
                    $displayAlbums = $albums->take(5);
                    $paddedAlbums  = $displayAlbums->pad(5, null);
                @endphp

                {{-- TOP ROW: 75% + 25% --}}
                <div class="row g-4 mb-5">
                    <div class="col-lg-9 gallery-item" data-aos="fade-up" data-aos-delay="100">
                        @if($paddedAlbums[0])
                            @php
                                $album = $paddedAlbums[0];
                                $name  = $isArabic ? ($album->album_name_ar ?? $album->album_name_en) : $album->album_name_en;
                            @endphp
                            <div class="gallery-card overflow-hidden clickable-album rounded-4 shadow-lg"
                                 data-album-id="{{ $album->id }}"
                                 style="cursor: pointer; height: 420px;">
                                <img src="{{ asset($album->cover_image) }}"
                                     alt="{{ $name }}"
                                     class="w-100 h-100 transition-all"
                                     style="object-fit: cover;" loading="lazy">
                                <div class="album-overlay">
                                    <h5 class="album-title fw-bold fs-4">{{ $name }}</h5>
                                    <small class="text-white-50">{{ $album->gallery->count() }} {{ __("photos") }}</small>
                                </div>
                            </div>
                        @endif
                    </div>

                    <div class="col-lg-3 gallery-item" data-aos="fade-up" data-aos-delay="200">
                        @if($paddedAlbums[1])
                            @php
                                $album = $paddedAlbums[1];
                                $name  = $isArabic ? ($album->album_name_ar ?? $album->album_name_en) : $album->album_name_en;
                            @endphp
                            <div class="gallery-card overflow-hidden clickable-album rounded-4 shadow-lg"
                                 data-album-id="{{ $album->id }}"
                                 style="cursor: pointer; height: 420px;">
                                <img src="{{ asset($album->cover_image) }}"
                                     alt="{{ $name }}"
                                     class="w-100 h-100 transition-all"
                                     style="object-fit: cover;" loading="lazy">
                                <div class="album-overlay">
                                    <h5 class="album-title fw-bold fs-5">{{ $name }}</h5>
                                    <small class="text-white-50">{{ $album->gallery->count() }} {{ __("photos") }}</small>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>

                {{-- BOTTOM ROW: 3 Equal --}}
                <div class="row g-4">
                    @foreach([2,3,4] as $i)
                        <div class="col-md-4 gallery-item" data-aos="fade-up" data-aos-delay="{{ ($i-1)*150 }}">
                            @if(isset($paddedAlbums[$i]) && $paddedAlbums[$i])
                                @php
                                    $album = $paddedAlbums[$i];
                                    $name  = $isArabic ? ($album->album_name_ar ?? $album->album_name_en) : $album->album_name_en;
                                @endphp
                                <div class="gallery-card overflow-hidden clickable-album rounded-4 shadow-lg"
                                     data-album-id="{{ $album->id }}"
                                     style="cursor: pointer; height: 300px;">
                                    <img src="{{ asset($album->cover_image) }}"
                                         alt="{{ $name }}"
                                         class="w-100 h-100 transition-all"
                                         style="object-fit: cover;" loading="lazy">
                                    <div class="album-overlay">
                                        <h5 class="album-title fw-bold fs-5">{{ $name }}</h5>
                                        <small class="text-white-50">{{ $album->gallery->count() }} {{ __("photos") }}</small>
                                    </div>
                                </div>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</section>

{{-- ==================== VIDEO GALLERY ==================== --}}
<section class="video-section py-6 bg-light" dir="{{ $dir }}">
    <div class="container">
        <h2 class="text-danger fw-bold display-5 mb-5 text-center position-relative" data-aos="fade-up">
            {{ __("Video Gallery") }}
            <span class="underline-red"></span>
        </h2>

        @if($videoAlbums->isEmpty())
            <p class="text-center text-muted fs-4">{{ __("No videos available.") }}</p>
        @else
            <div class="gallery-grid">
                @php
                    $allVideos     = $videoAlbums->flatMap->videos;
                    $displayVideos = $allVideos->take(5);
                    $paddedVideos  = $displayVideos->pad(5, null);
                @endphp

                {{-- TOP ROW: 75% + 25% --}}
                <div class="row g-4 mb-5">
                    <div class="col-lg-9 gallery-item" data-aos="fade-up" data-aos-delay="100">
                        @if($paddedVideos[0])
                            @php
                                $video = $paddedVideos[0];
                                $title = $isArabic ? ($video->title_ar ?? $video->title_en) : $video->title_en;
                            @endphp
                            <div class="gallery-card overflow-hidden clickable-video rounded-4 shadow-lg"
                                 data-video-url="{{ $video->video_url ?? asset($video->video) }}"
                                 data-video-title="{{ $title }}"
                                 style="cursor: pointer; height: 420px;">
                                <img src="{{ $video->thumbnail ?? videoThumbnail($video->video_url ?? null) }}"
                                     alt="{{ $title }}"
                                     class="w-100 h-100 transition-all"
                                     style="object-fit: cover;" loading="lazy">
                                <div class="play-icon">
                                    <svg viewBox="0 0 24 24" width="100" height="100" fill="rgba(255,255,255,0.95)">
                                        <path d="M8 5v14l11-7z"/>
                                    </svg>
                                </div>
                                <div class="album-overlay">
                                    <h5 class="album-title fw-bold fs-4">{{ $title }}</h5>
                                </div>
                            </div>
                        @endif
                    </div>

                    <div class="col-lg-3 gallery-item" data-aos="fade-up" data-aos-delay="200">
                        @if($paddedVideos[1])
                            @php
                                $video = $paddedVideos[1];
                                $title = $isArabic ? ($video->title_ar ?? $video->title_en) : $video->title_en;
                            @endphp
                            <div class="gallery-card overflow-hidden clickable-video rounded-4 shadow-lg"
                                 data-video-url="{{ $video->video_url ?? asset($video->video) }}"
                                 data-video-title="{{ $title }}"
                                 style="cursor: pointer; height: 420px;">
                                <img src="{{ $video->thumbnail ?? videoThumbnail($video->video_url ?? null) }}"
                                     alt="{{ $title }}"
                                     class="w-100 h-100 transition-all"
                                     style="object-fit: cover;" loading="lazy">
                                <div class="play-icon">
                                    <svg viewBox="0 0 24 24" width="70" height="70" fill="rgba(255,255,255,0.95)">
                                    <path d="M8 5v14l11-7z"/>
                                    </svg>
                                </div>
                                <div class="album-overlay">
                                    <h5 class="album-title fw-bold fs-5">{{ $title }}</h5>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>

                {{-- BOTTOM ROW: 3 Equal --}}
                <div class="row g-4">
                    @foreach([2,3,4] as $i)
                        <div class="col-md-4 gallery-item" data-aos="fade-up" data-aos-delay="{{ ($i-1)*150 }}">
                            @if(isset($paddedVideos[$i]) && $paddedVideos[$i])
                                @php
                                    $video = $paddedVideos[$i];
                                    $title = $isArabic ? ($video->title_ar ?? $video->title_en) : $video->title_en;
                                @endphp
                                <div class="gallery-card overflow-hidden clickable-video rounded-4 shadow-lg"
                                     data-video-url="{{ $video->video_url ?? asset($video->video) }}"
                                     data-video-title="{{ $title }}"
                                     style="cursor: pointer; height: 300px;">
                                    <img src="{{ $video->thumbnail ?? videoThumbnail($video->video_url ?? null) }}"
                                         alt="{{ $title }}"
                                         class="w-100 h-100 transition-all"
                                         style="object-fit: cover;" loading="lazy">
                                    <div class="play-icon">
                                        <svg viewBox="0 0 24 24" width="70" height="70" fill="rgba(255,255,255,0.95)">
                                            <path d="M8 5v14l11-7z"/>
                                        </svg>
                                    </div>
                                    <div class="album-overlay">
                                        <h5 class="album-title fw-bold fs-5">{{ $title }}</h5>
                                    </div>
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
        <div class="modal-header text-center py-4 bg-gradient-success text-white">
            <h3 id="modalAlbumTitle" class="mb-0"></h3>
        </div>
        <div class="swiper myGallerySwiper">
            <div class="swiper-wrapper" id="swiperWrapper"></div>
            <div class="swiper-button-prev text-white"></div>
            <div class="swiper-button-next text-white"></div>
            <div class="swiper-pagination"></div>
        </div>
        <div class="modal-caption px-4 py-3 bg-white border-top">
            <div id="caption" class="image-name fw-bold text-success"></div>
            <div id="imageCounter" class="text-muted"></div>
            <a id="downloadBtn" class="nav-btn download-btn" download>
                <i class="bi bi-download"></i> {{ __("Download") }}
            </a>
        </div>
        <div class="swiper myGalleryThumbs mt-4">
            <div class="swiper-wrapper" id="thumbsWrapper"></div>
        </div>
    </div>
</div>

{{-- ==================== VIDEO LIGHTBOX MODAL ==================== --}}
<div id="videoModal" class="modal" aria-hidden="true" role="dialog">
    <div class="modal-inner" style="max-width: 960px; padding: 0; background: #000; border-radius: 20px; overflow: hidden;">
        <button class="close text-white" style="top: 20px; right: 25px; font-size: 45px;">×</button>
        <div class="ratio ratio-16x9">
            <iframe id="videoPlayer" src="" frameborder="0" allow="autoplay; fullscreen; picture-in-picture" allowfullscreen></iframe>
        </div>
        <div class="p-4 bg-dark text-white text-center">
            <h5 id="videoModalTitle" class="mb-0 fw-bold fs-5"></h5>
        </div>
    </div>
</div>


{{-- ==================== STYLES ==================== --}}
<style>
    /* (unchanged – copy the original <style> block you already have) */
    .gallery-card{position:relative;height:280px;overflow:hidden;box-shadow:0 4px 12px rgba(0,0,0,.1);transition:transform .3s,box-shadow .3s;border-radius:8px}
    .gallery-card:hover{transform:translateY(-6px);box-shadow:0 12px 20px rgba(0,0,0,.15)}
    .gallery-card img{width:100%;height:100%;object-fit:cover;transition:transform .5s}
    .gallery-card:hover img{transform:scale(1.08)}
    .album-overlay{position:absolute;bottom:0;left:0;right:0;background:rgba(0,0,0,.7);color:#fff;padding:12px;text-align:center;opacity:0;transition:opacity .3s}
    .gallery-card:hover .album-overlay{opacity:1}
    .album-title{margin:0;font-size:1rem;font-weight:500}
    .play-icon{position:absolute;top:50%;left:50%;transform:translate(-50%,-50%);opacity:0;transition:opacity .3s;pointer-events:none}
    .gallery-card:hover .play-icon{opacity:1}
    .gallery-grid .gallery-item:nth-child(1) .gallery-card,
    .gallery-grid .gallery-item:nth-child(2) .gallery-card{height:320px}
    .gallery-grid .gallery-item:nth-child(3) .gallery-card,
    .gallery-grid .gallery-item:nth-child(4) .gallery-card,
    .gallery-grid .gallery-item:nth-child(5) .gallery-card{height:320px}
    @media(max-width:992px){.gallery-card{height:220px !important}
        .gallery-grid .gallery-item:nth-child(1) .gallery-card,
        .gallery-grid .gallery-item:nth-child(2) .gallery-card{height:260px !important}}
    @media(max-width:768px){.gallery-card{height:200px !important;margin-bottom:1rem}
        .gallery-grid .gallery-item:nth-child(1) .gallery-card,
        .gallery-grid .gallery-item:nth-child(2) .gallery-card{height:220px !important}}
    .modal{display:none;position:fixed;inset:0;background:rgba(0,0,0,.9);backdrop-filter:blur(8px);z-index:9999;align-items:center;justify-content:center;padding:1rem}
    .modal.show{display:flex;animation:fadeIn .3s}
    @keyframes fadeIn{from{opacity:0}to{opacity:1}}
    .modal-inner{background:#fff;border-radius:12px;width:90%;max-width:960px;padding:20px;position:relative;box-shadow:0 20px 50px rgba(0,0,0,.3);animation:scaleIn .3s}
    @keyframes scaleIn{from{transform:scale(.95);opacity:0}to{transform:scale(1);opacity:1}}
    .close{position:absolute;top:12px;right:18px;font-size:32px;background:none;border:none;color:#666;cursor:pointer}
    .close:hover{color:#f44336}
    .modal-header{margin-bottom:12px}
    #modalAlbumTitle,#videoModalTitle{font-size:1.5rem;color:#8b3a2b;font-weight:600}
    .swiper img{max-height:65vh;width:auto;margin:auto;display:block;border-radius:8px}
    .swiper-button-prev,.swiper-button-next{color:#fff;background:rgba(0,0,0,.4);border-radius:50%;width:44px;height:44px}
    .swiper-button-prev:after,.swiper-button-next:after{font-size:20px}
    .swiper-pagination-bullet{background:#ccc;opacity:1}
    .swiper-pagination-bullet-active{background:#8b3a2b}
    .modal-caption{margin-top:12px;display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:10px;color:#333}
    .image-name{flex:1;font-weight:500;color:#8b3a2b}
    #imageCounter{font-weight:500}
    .download-btn{background:#8b3a2b;color:#fff;padding:8px 16px;border-radius:8px;text-decoration:none;font-size:.9rem}
    .download-btn:hover{background:#72301f}
    .myGalleryThumbs .swiper-slide{width:80px;height:80px;opacity:.5;cursor:pointer;border:2px solid transparent;border-radius:5px;overflow:hidden}
    .myGalleryThumbs .swiper-slide-thumb-active,.myGalleryThumbs .swiper-slide:hover{opacity:1;border-color:#8b3a2b}
</style>

{{-- ==================== JAVASCRIPT ==================== --}}
<script>
document.addEventListener('DOMContentLoaded', function () {
    // ---------- IMAGE GALLERY DATA ----------
    const albumsData = {!! json_encode(
        $albums->mapWithKeys(fn($album) => [
            $album->id => $album->gallery->map(fn($img) => [
                'src'   => asset($img->image),
                'alt'   => app()->getLocale() === 'ar'
                            ? ($img->title_ar ?? $img->title_en ?? $img->alt)
                            : ($img->title_en ?? $img->alt),
                'title' => app()->getLocale() === 'ar'
                            ? ($img->title_ar ?? $img->title_en)
                            : $img->title_en,
            ])->toArray()
        ])->toArray()
    ) !!};

    const albumNames = {!! json_encode(
        $albums->mapWithKeys(fn($album) => [
            $album->id => app()->getLocale() === 'ar'
                         ? ($album->album_name_ar ?? $album->album_name_en)
                         : $album->album_name_en
        ])->toArray()
    ) !!};

    // ---------- DOM ----------
    const imageModal    = document.getElementById('galleryModal');
    const videoModal    = document.getElementById('videoModal');
    const modalTitle    = document.getElementById('modalAlbumTitle');
    const videoTitle    = document.getElementById('videoModalTitle');
    const wrapper       = document.getElementById('swiperWrapper');
    const thumbsWrapper = document.getElementById('thumbsWrapper');
    const caption       = document.getElementById('caption');
    const counter       = document.getElementById('imageCounter');
    const downloadBtn   = document.getElementById('downloadBtn');
    const videoPlayer   = document.getElementById('videoPlayer');

    let mainSwiper = null;
    let thumbsSwiper = null;

    // ---------- OPEN IMAGE ALBUM ----------
    function openImageAlbum(albumId, startIndex = 0) {
        const images = albumsData[albumId] || [];
        if (!images.length) return;

        modalTitle.textContent = albumNames[albumId] || 'Gallery';
        wrapper.innerHTML = '';
        thumbsWrapper.innerHTML = '';

        images.forEach((img, i) => {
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

    // ---------- OPEN VIDEO ----------
    document.querySelectorAll('.clickable-video').forEach(card => {
        card.addEventListener('click', function () {
            const url   = this.dataset.videoUrl;
            const title = this.dataset.videoTitle;

            videoTitle.textContent = title;

            if (url.includes('youtube.com') || url.includes('youtu.be')) {
                const id = url.includes('youtu.be') ? url.split('/').pop() : url.split('v=')[1]?.split('&')[0];
                videoPlayer.src = `https://www.youtube.com/embed/${id}?autoplay=1`;
            } else if (url.includes('vimeo.com')) {
                const id = url.split('/').pop();
                videoPlayer.src = `https://player.vimeo.com/video/${id}?autoplay=1`;
            } else {
                videoPlayer.src = url + '?autoplay=1';
            }

            videoModal.classList.add('show');
        });
    });

    // ---------- CLOSE MODALS ----------
    function closeModal(modal) {
        modal.classList.remove('show');
        if (modal === imageModal && mainSwiper) mainSwiper.slideTo(0);
        if (modal === videoModal) videoPlayer.src = '';
    }

    document.querySelectorAll('.modal .close').forEach(btn => {
        btn.addEventListener('click', () => closeModal(btn.closest('.modal')));
    });

    document.querySelectorAll('.modal').forEach(modal => {
        modal.addEventListener('click', e => e.target === modal && closeModal(modal));
    });

    // ---------- IMAGE ALBUM CLICK ----------
    document.querySelectorAll('.clickable-album').forEach(card => {
        card.addEventListener('click', () => openImageAlbum(card.dataset.albumId));
    });

    // ---------- KEYBOARD ----------
    window.addEventListener('keydown', e => {
        if (e.key === 'Escape') {
            closeModal(imageModal);
            closeModal(videoModal);
        }
        if (mainSwiper && imageModal.classList.contains('show')) {
            if (e.key === 'ArrowRight') mainSwiper.slideNext();
            if (e.key === 'ArrowLeft')  mainSwiper.slidePrev();
        }
    });
});
</script>

@endsection