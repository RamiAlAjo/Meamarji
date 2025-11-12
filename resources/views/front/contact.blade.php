@extends('front.layouts.app')
@section('content')

{{-- ============================================================== --}}
{{--  CSS (unchanged – copy-paste from your original file)            --}}
{{-- ============================================================== --}}
<style>
/* (All the CSS you already wrote – keep exactly the same) */
.contact-us-final{background:#fff;font-family:inherit;direction:{{ $dir }};}
.title-main{font-size:2.5rem;font-weight:700;line-height:1.2;color:#222;margin-bottom:2.5rem;}
.title-main .underline-green{position:relative;display:inline-block;}
.title-main .underline-green::after{content:"";position:absolute;{{ $isArabic?'right:0;':'left:0;' }}bottom:-10px;width:100%;height:5px;background:linear-gradient(90deg,#a6ce39,#8fb339);border-radius:3px;}
.contact-item{display:flex;align-items:flex-start;margin-bottom:1.8rem;{{ $isArabic?'flex-direction:row-reverse;text-align:right;':'' }}}
.contact-item i{color:#a6ce39;font-size:1.5rem;{{ $isArabic?'margin-left:1rem;margin-right:0;':'margin-right:1rem;' }}margin-top:.2rem;flex-shrink:0;}
.contact-item strong{font-weight:600;font-size:1rem;display:block;margin-bottom:.4rem;color:#333;}
.contact-item a{color:#a6ce39;text-decoration:none;font-weight:500;font-size:1.05rem;}
.contact-item a:hover{text-decoration:underline;}
#leaflet-map{height:380px;border-radius:16px;overflow:hidden;box-shadow:0 10px 30px rgba(0,0,0,.12);border:4px solid #a6ce39;z-index:1;}
.custom-marker-icon{background:#a6ce39;border:3px solid #fff;border-radius:50%;width:36px;height:36px;display:flex;align-items:center;justify-content:center;box-shadow:0 4px 12px rgba(166,206,57,.5);animation:pulse 2s infinite;}
.custom-marker-icon i{color:#fff;font-size:1rem;}
@keyframes pulse{0%{box-shadow:0 0 0 0 rgba(166,206,57,.7)}70%{box-shadow:0 0 0 15px rgba(166,206,57,0)}100%{box-shadow:0 0 0 0 rgba(166,206,57,0)}}
.line-before{position:relative;text-align:center;font-size:1.3rem;font-weight:600;color:#a6ce39;margin:4rem 0 2rem;}
.line-before::before{content:"";position:absolute;top:50%;left:0;right:0;height:2px;background:linear-gradient(90deg,transparent,#a6ce39,transparent);z-index:0;}
.line-before span{background:#fff;padding:0 2rem;position:relative;z-index:1;}
.contact-form{max-width:700px;margin:0 auto;padding:3rem;background:#f8f9fa;border-radius:24px;box-shadow:0 15px 40px rgba(166,206,57,.15);border:1px solid rgba(166,206,57,.2);}
.input-pill{border-radius:50px!important;border:2px solid #e0e0e0;padding:.8rem 1.5rem;font-size:1rem;transition:all .3s;}
.input-pill:focus{border-color:#a6ce39;box-shadow:0 0 0 .3rem rgba(166,206,57,.25);}
.textarea-rounded{border-radius:20px!important;border:2px solid #e0e0e0;padding:1rem 1.5rem;resize:none;min-height:130px;}
.textarea-rounded:focus{border-color:#a6ce39;box-shadow:0 0 0 .3rem rgba(166,206,57,.25);}
.btn-message{background:linear-gradient(135deg,#a6ce39,#8fb339);border:none;border-radius:50px;padding:.8rem 3.5rem;font-weight:700;font-size:1.1rem;color:#fff;transition:all .4s;box-shadow:0 8px 20px rgba(166,206,57,.3);}
.btn-message:hover{transform:translateY(-4px);box-shadow:0 15px 30px rgba(166,206,57,.4);background:linear-gradient(135deg,#8fb339,#a6ce39);}
@media (max-width:992px){.title-main{font-size:2.1rem;}#leaflet-map{height:300px;margin-top:2rem;}}
@media (max-width:576px){.contact-item{flex-direction:column;text-align:center;}.contact-item i{margin:0 0 .8rem 0 !important;}.contact-form{padding:2rem;}}
</style>

{{-- ============================================================== --}}
{{--  CONTACT SECTION                                                --}}
{{-- ============================================================== --}}
<section class="contact-us-final py-5" dir="{{ $dir }}">
    <div class="container">

        {{-- 1. TITLE --}}
        <div class="text-center mb-5" data-aos="fade-up">
            <h2 class="title-main">
                {{ __("Need any help?") }}<br>
                <span class="underline-green">{{ __("Get in touch with us") }}</span>
            </h2>
            <p class="text-muted lh-lg col-lg-8 mx-auto fs-5">
                {{ $settings?->website_description ?? __("Lorem ipsum dolor sit amet, consectetur adipiscing elit.") }}
            </p>
        </div>

        {{-- 2. CONTACT INFO + LEAFLET MAP --}}
        <div class="row g-5 align-items-stretch">

            {{-- LEFT – CONTACT INFO --}}
            <div class="col-lg-6 contact-info" data-aos="fade-{{ $isArabic ? 'left' : 'right' }}">

                {{-- Phone (first number) --}}
                <div class="contact-item">
                    <i class="bi bi-telephone-fill"></i>
                    <div>
                        <strong>{{ __("Have any question?") }}</strong>
                        <a href="tel:{{ $cleanPhone }}">{{ $firstPhone }}</a>

                        {{-- Show extra numbers (if any) --}}
                        @if(count($phones) > 1)
                            <div class="small text-muted mt-1">
                                @foreach(array_slice($phones, 1) as $p)
                                    <a href="tel:{{ preg_replace('/[^0-9+]/', '', $p) }}" class="d-block">{{ $p }}</a>
                                @endforeach
                            </div>
                        @endif
                    </div>
                </div>

                {{-- Email --}}
                <div class="contact-item">
                    <i class="bi bi-envelope-fill"></i>
                    <div>
                        <strong>{{ __("Write email") }}</strong>
                        <a href="mailto:{{ $email }}">{{ $email }}</a>
                    </div>
                </div>

                {{-- Address (primary location) --}}
                <div class="contact-item">
                    <i class="bi bi-geo-alt-fill"></i>
                    <div>
                        <strong>{{ __("Visit any time") }}</strong>
                        <div class="small text-muted lh-lg">{!! nl2br(e($locAddr)) !!}</div>
                    </div>
                </div>

            </div>

            {{-- RIGHT – LEAFLET MAP --}}
            <div class="col-lg-6 map-col" data-aos="fade-{{ $isArabic ? 'right' : 'left' }}">
                {{-- Optional: location selector --}}
                @if(count($locations) > 1)
                    <div class="mb-3 text-end">
                        <select id="location-switcher" class="form-select form-select-sm w-auto d-inline-block">
                            @foreach($locations as $i => $loc)
                                <option value="{{ $i }}" {{ $i===0 ? 'selected' : '' }}>
                                    {{ $loc['name'] ?? __('Location') . ' ' . ($i+1) }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                @endif

                <div id="leaflet-map"></div>
            </div>
        </div>

        {{-- 3. LINE + FORM TITLE --}}
        <div class="text-center my-5" data-aos="fade-up">
            <p class="line-before"><span>{{ __("— Contact with us now ?") }}</span></p>
        </div>

        {{-- 4. CONTACT FORM --}}
        <div class="contact-form" data-aos="fade-up" data-aos-delay="200">
            <form action="{{ route('contact.store') ?? '#' }}" method="POST" class="needs-validation" novalidate>
                @csrf
                <div class="row g-4">
                    <div class="col-md-6">
                        <input type="text" name="name" class="form-control input-pill" placeholder="{{ __('Name') }}" required>
                        <div class="invalid-feedback">{{ __('Please enter your name.') }}</div>
                    </div>
                    <div class="col-md-6">
                        <input type="email" name="email" class="form-control input-pill" placeholder="{{ __('Email') }}" required>
                        <div class="invalid-feedback">{{ __('Please enter a valid email.') }}</div>
                    </div>
                    <div class="col-md-6">
                        <input type="text" name="subject" class="form-control input-pill" placeholder="{{ __('Subject') }}" required>
                        <div class="invalid-feedback">{{ __('Please enter a subject.') }}</div>
                    </div>
                    <div class="col-md-6">
                        <input type="tel" name="phone" class="form-control input-pill" placeholder="{{ __('Phone') }}" required>
                        <div class="invalid-feedback">{{ __('Please enter your phone.') }}</div>
                    </div>
                    <div class="col-12">
                        <textarea name="message" rows="5" class="form-control textarea-rounded" placeholder="{{ __('Message') }}" required></textarea>
                        <div class="invalid-feedback">{{ __('Please write a message.') }}</div>
                    </div>
                    <div class="col-12 text-center mt-4">
                        <button type="submit" class="btn btn-message px-5">
                            {{ __("Send Message") }}
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</section>

{{-- ============================================================== --}}
{{--  LEAFLET + JS LOGIC                                            --}}
{{-- ============================================================== --}}
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {
    // --------------------------------------------------------------
    // 1. Prepare data (PHP → JS)
    // --------------------------------------------------------------
    const locations = @json($locations);   // safe because it's pure JSON
    let currentIdx = 0;

    // --------------------------------------------------------------
    // 2. Initialise map
    // --------------------------------------------------------------
    const map = L.map('leaflet-map').setView([{{ $lat }}, {{ $lng }}], 16);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>'
    }).addTo(map);

    const markerIcon = L.divIcon({
        className: 'custom-marker-icon',
        html: '<i class="bi bi-geo-alt-fill"></i>',
        iconSize: [36, 36],
        iconAnchor: [18, 36],
        popupAnchor: [0, -36]
    });

    let marker = L.marker([{{ $lat }}, {{ $lng }}], { icon: markerIcon }).addTo(map);
    updatePopup(marker, locations[currentIdx]);

    // --------------------------------------------------------------
    // 3. Switch location (if selector exists)
    // --------------------------------------------------------------
    const selector = document.getElementById('location-switcher');
    if (selector) {
        selector.addEventListener('change', function () {
            currentIdx = parseInt(this.value);
            const loc = locations[currentIdx];
            map.setView([loc.lat, loc.lng], 16);
            marker.setLatLng([loc.lat, loc.lng]);
            updatePopup(marker, loc);
        });
    }

    // --------------------------------------------------------------
    // 4. Helper – update popup
    // --------------------------------------------------------------
    function updatePopup(m, loc) {
        const name = loc.name ? `<strong style="color:#a6ce39;">${loc.name}</strong><br>` : '';
        const addr = (loc.address || '').replace(/\n/g, '<br>');
        m.bindPopup(`
            <div style="text-align:center;font-family:inherit;">
                ${name}
                <small>${addr}</small>
            </div>
        `).openPopup();
    }

    // --------------------------------------------------------------
    // 5. Responsive
    // --------------------------------------------------------------
    window.addEventListener('resize', () => map.invalidateSize());

    // --------------------------------------------------------------
    // 6. Form validation (Bootstrap 5)
    // --------------------------------------------------------------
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

@endsection