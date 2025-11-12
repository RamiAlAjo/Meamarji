@extends('front.layouts.app')
@section('content')

@php
    $locale = app()->getLocale();
    $isArabic = $locale === 'ar';

    $mission = $mission ?? \App\Models\OurMissionWithStats::first();
    $about   = $about ?? \App\Models\AboutUs::first();
    $banner  = $banner ?? \App\Models\AboutBannerSection::first();

    $defaults = [
        'title'       => __("We Are Full Service<br><span class=\"text-success\">Structural Construction</span>"),
        'description' => __("At the heart of our studio lies a deep commitment to creating spaces that are as intelligent as they are inspiring. We believe that architecture and interior design are not just about structures or aesthetics — they’re about shaping meaningful, sustainable, and transformative experiences."),
        'image_left'  => "https://images.unsplash.com/photo-1581093450021-4a7360e9a6b5?w=600&h=700&fit=crop",
        'image_right' => "https://images.unsplash.com/photo-1503387762-592deb58ef4e?w=600&h=600&fit=crop",
        'years'       => 10,
        'stats'       => [
            ['value' => 1037, 'en' => 'Projects Completed', 'ar' => 'مشاريع مكتملة'],
            ['value' => 137,  'en' => 'Happy Clients',       'ar' => 'عملاء سعداء'],
            ['value' => 10,   'en' => 'Years Experience',   'ar' => 'سنوات خبرة'],
            ['value' => 17,   'en' => 'Awards Won',         'ar' => 'جوائز فوز'],
        ],
    ];

    $title = $isArabic && $mission?->title_ar
        ? $mission->title_ar
        : ($mission?->title_en ?? $defaults['title']);

    $description = $isArabic && $mission?->description_ar
        ? $mission->description_ar
        : ($mission?->description_en ?? $defaults['description']);

    $imageLeft  = $mission?->image_left ? asset($mission->image_left) : $defaults['image_left'];
    $imageRight = $mission?->image_right ? asset($mission->image_right) : $defaults['image_right'];
    $years      = $mission?->years ?? $defaults['years'];
    $stats      = $mission?->stats ?? $defaults['stats'];
@endphp

<!-- STRUCTURAL CONSTRUCTION SECTION – FULLY RESPONSIVE -->
<section class="structural-section py-4 py-md-5 py-lg-6 overflow-hidden {{ $isArabic ? 'text-end' : '' }}">
  <div class="container">
    <div class="row align-items-center justify-content-between {{ $isArabic ? 'flex-row-reverse' : '' }} g-4 g-lg-5">

      <!-- Image Group – Responsive -->
      <div class="col-12 col-lg-6 mb-4 mb-lg-0">
        <div class="image-group position-relative mx-auto" data-aos="fade-{{ $isArabic ? 'left' : 'right' }}">

          <!-- Left Image -->
          <div class="img-wrapper img1-wrapper position-absolute">
            <img src="{{ $imageLeft }}"
                 alt="{{ __('Modern structural building under construction') }}"
                 class="img1 rounded-4 shadow-lg w-100 h-100 object-fit-cover" loading="lazy">
          </div>

          <!-- Right Image -->
          <div class="img-wrapper img2-wrapper position-absolute">
            <img src="{{ $imageRight }}"
                 alt="{{ __('Architectural landscape and blueprint planning') }}"
                 class="img2 rounded-4 shadow-lg w-100 h-100 object-fit-cover" loading="lazy">
          </div>

          <!-- Years Badge – Responsive Position -->
          <div class="years-badge position-absolute d-flex align-items-center justify-content-center rounded-circle bg-success text-white shadow-lg"
               data-aos="zoom-in" data-aos-delay="300">
            <div class="text-center">
              <span class="d-block fw-bold">{{ $years }}+</span>
              <small class="d-block fw-medium">{{ __('Years') }}</small>
            </div>
          </div>

        </div>
      </div>

      <!-- Text Content -->
      <div class="col-12 col-lg-6 {{ $isArabic ? 'pe-lg-5' : 'ps-lg-5' }}" data-aos="fade-{{ $isArabic ? 'right' : 'left' }}">
        <h4 class="display-6 display-md-5 fw-bold mb-3 lh-1 text-dark">
          {!! $title !!}
        </h4>
        <p class="lead text-muted mb-0 fs-6">
          {!! nl2br(e($description)) !!}
        </p>
      </div>

    </div>
  </div>
</section>

<!-- STATS STRIP – RESPONSIVE GRID -->
<section class="stats-strip py-4 py-md-5 text-center text-light"
         style="background: linear-gradient(135deg, #a6ce39 0%, #8fb339 100%);">
  <div class="container">
    <div class="row g-3 g-md-4 justify-content-center">
      @foreach($stats as $index => $stat)
        @php
          $delay = 100 + ($index * 100);
          $label = $isArabic && !empty($stat['ar']) ? $stat['ar'] : ($stat['en'] ?? '');
          $value = $stat['value'] ?? 0;
          $displayValue = in_array($index, [2, 3]) ? $value . '+' : $value;
        @endphp
        <div class="col-6 col-sm-3" data-aos="fade-up" data-aos-delay="{{ $delay }}">
          <h3 class="fw-bold mb-1 display-5 display-sm-4">{{ $displayValue }}</h3>
          <p class="mb-0 small text-white-75">{{ __($label) }}</p>
        </div>
      @endforeach
    </div>
  </div>
</section>

<!-- ABOUT US SECTION – RESPONSIVE -->
<section class="aboutus-section py-4 py-md-5 py-lg-6 bg-light" dir="auto">
    <div class="container">
        <div class="row align-items-center g-4 g-lg-5">

            <!-- Image -->
            <div class="col-12 col-lg-6 mb-4 mb-lg-0" data-aos="fade-right">
                <div class="ratio ratio-4x3 ratio-lg-1x1 rounded-4 overflow-hidden shadow-lg">
                    <img
                        src="{{ $about->image ? asset($about->image) : 'https://images.unsplash.com/photo-1600585154340-be6161a56a0c?w=800&h=600&fit=crop' }}"
                        alt="{{ $about->title ?? __('Team collaborating') }}"
                        class="w-100 h-100 object-fit-cover"
                        loading="lazy">
                </div>
            </div>

            <!-- Text + Skills -->
            <div class="col-12 col-lg-6" data-aos="fade-left">
                <h4 class="fst-italic text-success mb-2 fw-semibold fs-5">
                    {{ $isArabic && $about?->title_ar ? $about->title_ar : ($about?->title_en ?? __('About Us')) }}
                </h4>

                <h3 class="fw-bold mb-4 fs-4 fs-md-3">
                    {{ $isArabic && $about?->subtitle_ar ? $about->subtitle_ar : ($about?->subtitle_en ?? __('Watch the creative process behind our projects.')) }}
                </h3>

                @if (!empty($about->skills) && is_array($about->skills))
                    @foreach ($about->skills as $i => $skill)
                        @continue(
                            !is_array($skill) ||
                            (empty($skill['name_en']) && empty($skill['name_ar'])) ||
                            !isset($skill['percentage']) || !is_numeric($skill['percentage'])
                        )

                        @php
                            $skillName   = $isArabic && !empty($skill['name_ar']) ? $skill['name_ar'] : ($skill['name_en'] ?? 'Skill');
                            $percentage  = max(0, min(100, $skill['percentage']));
                            $icon        = $skill['icon'] ?? 'fas fa-cogs';
                        @endphp

                        <div class="skill-item mb-3 mb-md-4" data-aos="fade-up" data-aos-delay="{{ min($i * 100, 300) }}">
                            <div class="d-flex align-items-center justify-content-between mb-2">
                                <div class="d-flex align-items-center gap-2">
                                    <i class="{{ $icon }} text-success"></i>
                                    <span class="fw-semibold text-dark fs-6">{{ $skillName }}</span>
                                </div>
                                <span class="text-success fw-bold fs-6">{{ $percentage }}%</span>
                            </div>

                            <div class="progress skill-progress rounded-pill overflow-hidden" style="height:10px;">
                                <div class="progress-bar position-relative overflow-hidden"
                                     style="width:0%;background:linear-gradient(90deg,#8fb339,#a6ce39);"
                                     data-target="{{ $percentage }}"
                                     role="progressbar">
                                    <div class="progress-glow"></div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                @else
                    <p class="text-muted small">{{ __('No skills defined yet.') }}</p>
                @endif
            </div>
        </div>

        <!-- Description -->
        <div class="mt-4 mt-lg-5" data-aos="fade-up" data-aos-delay="200">
            <p class="text-muted lh-lg small fs-6" dir="auto">
                {!! nl2br(e(
                    $isArabic && $about?->description_ar
                        ? $about->description_ar
                        : ($about?->description_en ?? __('We are a passionate team of architects, engineers, and designers dedicated to turning visions into reality. From initial concept to final execution, every project reflects precision, innovation, and a relentless pursuit of excellence. Our collaborative approach ensures your ideas are not just built — they are elevated.'))
                )) !!}
            </p>
        </div>
    </div>
</section>

<!-- DREAM PROJECT BANNER – RESPONSIVE -->
<section class="dream-project-section position-relative text-center text-white d-flex align-items-center min-vh-75 min-vh-md-60"
    style="background-image:url('{{ $banner->background_image ? asset($banner->background_image) : 'https://images.unsplash.com/photo-1519389950472-22ab2f5f9d1c?w=1600&h=800&fit=crop' }}');
           background-size:cover;background-position:center;">
    <div class="overlay bg-dark opacity-50 position-absolute top-0 start-0 w-100 h-100"></div>
    <div class="content-wrapper position-relative z-3 py-5 py-md-6 container px-4" data-aos="zoom-in">
       <h2 class="display-5 display-md-4 fw-bold mb-4">
            <span class="d-block">
                {{ $isArabic && $banner?->title_ar ? $banner->title_ar : ($banner?->title_en ?? __("Let's Start Your New")) }}
            </span>
            <span class="text-gradient d-block">
                {{ $isArabic && $banner?->highlight_ar ? $banner->highlight_ar : ($banner?->highlight_en ?? __("Dream Project")) }}
            </span>
        </h2>
        <a href="{{ $banner->button_link ?? '#contact' }}"
           class="contact-btn btn btn-lg rounded-pill px-4 px-md-5 py-3 fw-semibold shadow-lg d-inline-flex align-items-center">
            {{ $isArabic && $banner?->button_text_ar ? $banner->button_text_ar : ($banner?->button_text_en ?? __("Contact Us Now")) }}
        </a>
    </div>
</section>

<!-- LOGOS SECTION – RESPONSIVE -->
<section class="logos-section py-4 py-md-5 bg-white">
    <div class="container">
        <div class="d-flex flex-wrap justify-content-center align-items-center gap-3 gap-md-5">
            @forelse($clients as $client)
                <img src="{{ $client->client_image ? asset($client->client_image) : 'https://via.placeholder.com/120x60?text=Logo' }}"
                     alt="{{ $client->title }} Logo"
                     class="logo-img"
                     loading="lazy"
                     style="height:50px;height:clamp(40px,8vw,60px);width:auto;object-fit:contain;">
            @empty
                <p class="text-muted text-center w-100 small">{{ __('No client logos added yet.') }}</p>
            @endforelse
        </div>
    </div>
</section>

<!-- RESPONSIVE STYLES -->
<style>
  :root{
    --green:#a6ce39;
    --green-dark:#8fb339;
    --green-light:#c3e874;
    --shadow-lg:0 15px 35px rgba(0,0,0,.12);
    --transition:all .4s cubic-bezier(.4,0,.2,1);
  }

  /* ==== IMAGE GROUP – RESPONSIVE ==== */
  .image-group{
    width:100%;
    max-width:560px;
    height:clamp(380px, 70vw, 440px);
    margin:0 auto;
  }

  .img1-wrapper, .img2-wrapper{
    width:clamp(220px, 45vw, 260px);
    height:clamp(280px, 55vw, 320px);
    position:absolute;
    border-radius:1rem;
    overflow:hidden;
    transition:var(--transition);
  }

  .img1-wrapper{ top:0; left:0; }
  .img2-wrapper{ top:clamp(90px, 20vw, 120px); left:clamp(200px, 40vw, 240px); }

  .img1, .img2{
    transition:var(--transition);
    filter:drop-shadow(0 8px 20px rgba(0,0,0,.15));
  }

  .img1:hover, .img2:hover{
    transform:translateY(-10px) scale(1.03);
    z-index:10;
  }

  /* ==== YEARS BADGE – RESPONSIVE ==== */
  .years-badge{
    width:clamp(70px, 15vw, 90px);
    height:clamp(70px, 15vw, 90px);
    background:var(--green);
    border:4px solid #fff;
    z-index:3;
    font-size:clamp(0.8rem, 2vw, 0.9rem);
  }

  /* Desktop: Fixed position */
  @media (min-width: 992px) {
    .years-badge{
      top:100px;
      left:210px;
    }
  }

  /* Tablet & Mobile: Center */
  @media (max-width: 991px) {
    .years-badge{
      top:50%;
      left:50%;
      transform:translate(-50%,-50%);
    }
  }

  /* ==== SKILLS BARS ==== */
  .skill-progress{
    background:#e9ecef;
    height:10px;
    border-radius:1rem;
    overflow:hidden;
    box-shadow:inset 0 2px 4px rgba(0,0,0,.1);
  }

  .skill-progress .progress-bar{
    width:0;
    height:100%;
    border-radius:1rem;
    transition:width 1.8s cubic-bezier(.4,0,.2,1);
    overflow:hidden;
  }

  .progress-glow{
    position:absolute;top:0;left:0;right:0;bottom:0;
    background:linear-gradient(90deg,transparent,rgba(255,255,255,.4),transparent);
    transform:translateX(-100%);
    animation:shimmer 2s infinite;
  }

  @keyframes shimmer{
    0%{transform:translateX(-100%);}
    100%{transform:translateX(100%);}
  }

  .text-gradient{
    background:linear-gradient(90deg,#c8cff7,#8cffc1);
    -webkit-background-clip:text;
    -webkit-text-fill-color:transparent;
    background-clip:text;
  }

  .contact-btn{
    background:var(--green-light);
    color:#333;
    transition:var(--transition);
  }
  .contact-btn:hover{
    background:#a2e35d;
    transform:translateY(-4px);
    box-shadow:0 12px 25px rgba(166,206,57,.35);
  }

  /* Mobile-first spacing */
  .display-6 { font-size: clamp(1.8rem, 5vw, 2.5rem); }
  .display-5 { font-size: clamp(2rem, 6vw, 3rem); }
</style>


<!-- JS – Skills Animation -->
<script>
  document.addEventListener('DOMContentLoaded', () => {
    AOS.init({ once: true, duration: 800, easing: 'ease-out-quart' });

    const observer = new IntersectionObserver(entries => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          const bar = entry.target;
          bar.style.width = bar.dataset.target + '%';
          observer.unobserve(bar);
        }
      });
    }, { threshold: 0.6 });

    document.querySelectorAll('.progress-bar[data-target]').forEach(bar => observer.observe(bar));
  });
</script>

@endsection