@extends('front.layouts.app')

@section('content')

@php
    $locale = app()->getLocale();
    $isArabic = $locale === 'ar';
    $dir = $isArabic ? 'rtl' : 'ltr';
@endphp

<section class="portfolio-section py-6" dir="{{ $dir }}">
    <div class="container">

        <!-- العنوان الرئيسي مع خط أخضر فاخر -->
        <div class="text-center mb-6" 
             data-aos="fade-up" 
             data-aos-duration="800">
            <h2 class="display-4 fw-bold text-success position-relative d-inline-block">
                {{ __("Our Portfolio") }}
                <span class="underline-green"></span>
            </h2>
            <p class="mt-4 text-muted fs-5 col-lg-8 mx-auto lh-lg">
                {{ __("Discover our latest engineering and construction projects in Jordan and beyond. Excellence in every detail.") }}
            </p>
        </div>

        <!-- حالة عدم وجود مشاريع -->
        @if($portfolios->isEmpty())
            <div class="text-center py-6" data-aos="fade-up">
                <div class="bg-light rounded-4 p-6 shadow-lg d-inline-block">
                    <i class="bi bi-briefcase fs-1 text-success mb-3"></i>
                    <p class="fs-4 text-muted">{{ __("No portfolio items available yet.") }}</p>
                </div>
            </div>
        @else
            <!-- شبكة المشاريع -->
            <div class="row g-5">
                @foreach($portfolios as $index => $portfolio)
                    @php
                        $title = $isArabic ? ($portfolio->title_ar ?? $portfolio->title_en) : $portfolio->title_en;
                        $desc  = $isArabic ? ($portfolio->description_ar ?? $portfolio->description_en) : $portfolio->description_en;
                        $client = $isArabic ? ($portfolio->client_ar ?? $portfolio->client_en) : $portfolio->client_en;
                        $delay = 100 + ($index * 100);
                    @endphp

                    <div class="col-lg-6 col-xl-4" 
                         data-aos="fade-up" 
                         data-aos-delay="{{ $delay }}">

                        <div class="portfolio-card bg-white rounded-4 shadow-lg overflow-hidden h-100 
                                    transition-all hover-lift position-relative">

                            <!-- صورة المشروع -->
                            @if($portfolio->image)
                                <div class="portfolio-img-wrapper">
                                    <img src="{{ asset($portfolio->image) }}" 
                                         alt="{{ $title }}" 
                                         class="w-100" 
                                         style="height: 280px; object-fit: cover;">
                                    <div class="img-overlay">
                                        <i class="bi bi-eye fs-2"></i>
                                    </div>
                                </div>
                            @endif

                            <div class="card-body p-5">

                                <!-- اسم المشروع + العميل -->
                                <h4 class="card-title fw-bold text-success mb-3">
                                    {{ $title }}
                                </h4>
                                @if($client)
                                    <p class="text-primary small mb-2">
                                        <i class="bi bi-building"></i> 
                                        {{ __("Client") }}: <strong>{{ $client }}</strong>
                                    </p>
                                @endif

                                <!-- الوصف -->
                                <p class="card-text text-muted lh-lg">
                                    {{ \Illuminate\Support\Str::limit($desc, 140) }}
                                </p>

                                <!-- المرفقات -->
                                <div class="attachments mt-4">

                                    <!-- فيديو يوتيوب أو محلي -->
                                    @if($portfolio->video_url || $portfolio->video)
                                        <div class="mb-3">
                                            <button class="btn btn-outline-danger btn-sm rounded-pill px-4 play-video-btn"
                                                    data-video="{{ $portfolio->video_url ?? asset($portfolio->video) }}">
                                                <i class="bi bi-play-circle"></i> {{ __("Watch Project Video") }}
                                            </button>
                                        </div>
                                    @endif

                                    <!-- PDF أو ملف -->
                                    @if($portfolio->resume || $portfolio->resume_url)
                                        <div class="text-center mt-3">
                                            <a href="{{ $portfolio->resume_url ?? asset($portfolio->resume) }}" 
                                               target="_blank" 
                                               class="btn btn-success rounded-pill px-5 py-3 shadow-sm hover-lift">
                                                <i class="bi bi-file-earmark-pdf"></i> 
                                                {{ __("Download Brochure") }}
                                            </a>
                                        </div>
                                    @endif

                                    <!-- معرض الصور -->
                                    @if($portfolio->gallery && $portfolio->gallery->count() > 0)
                                        <div class="mt-3 text-center">
                                            <button class="btn btn-outline-success btn-sm rounded-pill px-4 open-gallery-btn"
                                                    data-images="{{ json_encode($portfolio->gallery->pluck('image')->map(fn($img) => asset($img))->toArray()) }}"
                                                    data-titles="{{ json_encode($portfolio->gallery->pluck('title_' . ($isArabic ? 'ar' : 'en'))->toArray()) }}">
                                                <i class="bi bi-images"></i> 
                                                {{ __("View Gallery") }} ({{ $portfolio->gallery->count() }})
                                            </button>
                                        </div>
                                    @endif
                                </div>

                            </div>

                            <!-- تاريخ المشروع -->
                            @if($portfolio->completed_at)
                                <div class="position-absolute top-0 end-0 bg-success text-white small px-3 py-2 rounded-start-bottom">
                                    {{ \Carbon\Carbon::parse($portfolio->completed_at)->format('Y') }}
                                </div>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</section>

<!-- VIDEO MODAL -->
<div id="videoModal" class="modal fade" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content bg-dark rounded-4 overflow-hidden">
            <div class="modal-header border-0 pb-0">
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-0">
                <div class="ratio ratio-16x9">
                    <iframe id="portfolioVideoPlayer" src="" allowfullscreen></iframe>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- IMAGE GALLERY MODAL -->
<div id="portfolioGalleryModal" class="modal fade" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-xl">
        <div class="modal-content bg-transparent border-0">
            <div class="modal-header border-0 justify-content-end">
                <button type="button" class="btn-close btn-close-white fs-3 shadow-lg" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-0">
                <div class="swiper portfolioGallerySwiper">
                    <div class="swiper-wrapper" id="gallerySlides"></div>
                    <div class="swiper-button-next text-white"></div>
                    <div class="swiper-button-prev text-white"></div>
                    <div class="swiper-pagination"></div>
                </div>
                <div class="text-center mt-3">
                    <p class="text-white" id="galleryCaption"></p>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .portfolio-card {
        transition: all 0.4s ease;
        border: 1px solid rgba(166,206,57,0.15);
    }
    .portfolio-card:hover {
        transform: translateY(-15px);
        box-shadow: 0 25px 50px rgba(166,206,57,0.25) !important;
    }
    .portfolio-img-wrapper {
        position: relative;
        overflow: hidden;
    }
    .portfolio-img-wrapper img {
        transition: transform 0.6s ease;
    }
    .portfolio-card:hover .portfolio-img-wrapper img {
        transform: scale(1.1);
    }
    .img-overlay {
        position: absolute;
        inset: 0;
        background: rgba(166,206,57,0.9);
        display: flex;
        align-items: center;
        justify-content: center;
        opacity: 0;
        transition: opacity 0.4s ease;
    }
    .portfolio-card:hover .img-overlay {
        opacity: 1;
    }
    .hover-lift {
        transition: all 0.3s ease;
    }
    .hover-lift:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 30px rgba(166,206,57,0.3) !important;
    }
    .underline-green {
        position: absolute;
        bottom: -15px;
        left: 50%;
        transform: translateX(-50%);
        width: 130px;
        height: 6px;
        background: linear-gradient(90deg, #a6ce39, #8fb339);
        border-radius: 3px;
    }
    .portfolioGallerySwiper .swiper-slide img {
        width: 100%;
        height: 80vh;
        object-fit: contain;
    }
    .swiper-button-next, .swiper-button-prev {
        background: rgba(166,206,57,0.9);
        width: 50px;
        height: 50px;
        border-radius: 50%;
    }
    .swiper-button-next:after, .swiper-button-prev:after {
        font-size: 20px;
        color: white;
    }
</style>

<script>
// تشغيل الفيديو
document.querySelectorAll('.play-video-btn').forEach(btn => {
    btn.addEventListener('click', function() {
        const url = this.dataset.video;
        let embed = '';
        if (url.includes('youtube.com') || url.includes('youtu.be')) {
            const id = url.includes('youtu.be') ? url.split('/').pop() : url.split('v=')[1]?.split('&')[0];
            embed = `https://www.youtube.com/embed/${id}?autoplay=1`;
        } else if (url.includes('vimeo.com')) {
            const id = url.split('/').pop();
            embed = `https://player.vimeo.com/video/${id}?autoplay=1`;
        } else {
            embed = url + '?autoplay=1';
        }
        document.getElementById('portfolioVideoPlayer').src = embed;
        new bootstrap.Modal(document.getElementById('videoModal')).show();
    });
});

// فتح معرض الصور
document.querySelectorAll('.open-gallery-btn').forEach(btn => {
    btn.addEventListener('click', function() {
        const images = JSON.parse(this.dataset.images);
        const titles = JSON.parse(this.dataset.titles);
        const wrapper = document.getElementById('gallerySlides');
        wrapper.innerHTML = '';
        
        images.forEach((img, i) => {
            wrapper.innerHTML += `
                <div class="swiper-slide">
                    <img src="${img}" alt="Project Image ${i+1}" loading="lazy">
                </div>
            `;
        });

        document.getElementById('galleryCaption').textContent = titles[0] || '';
        
        const swiper = new Swiper('.portfolioGallerySwiper', {
            loop: true,
            navigation: {
                nextEl: '.swiper-button-next',
                prevEl: '.swiper-button-prev',
            },
            pagination: { el: '.swiper-pagination', clickable: true },
            on: {
                slideChange: function() {
                    document.getElementById('galleryCaption').textContent = titles[this.realIndex] || '';
                }
            }
        });

        new bootstrap.Modal(document.getElementById('portfolioGalleryModal')).show();
    });
});

// تنظيف عند إغلاق المودال
document.getElementById('videoModal').addEventListener('hidden.bs.modal', () => {
    document.getElementById('portfolioVideoPlayer').src = '';
});
</script>

@endsection