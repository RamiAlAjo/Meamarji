@extends('admin.layouts.app')

@section('title', __('Website Settings'))

@section('content')
<div class="container-fluid py-4">
    <div class="row">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-bottom">
                    <h5 class="mb-0 text-dark">
                        <i class="fas fa-cog me-2"></i>
                        {{ __('Website Settings') }}
                    </h5>
                </div>

                <div class="card-body p-4">
                    @if(session('status-success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <i class="fas fa-check-circle me-2"></i>{{ session('status-success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    @if(session('status-error'))
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <i class="fas fa-exclamation-triangle me-2"></i>{{ session('status-error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    <form action="{{ route('admin.setting.store') }}" method="POST" enctype="multipart/form-data" id="settingsForm">
                        @csrf

                        <!-- SEO & General Info -->
                        <div class="row g-4 mb-5">
                            <div class="col-12">
                                <h6 class="text-success fw-bold mb-3">
                                    <i class="fas fa-globe me-2"></i>{{ __('General & SEO') }}
                                </h6>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">{{ __('Website Title') }}</label>
                                <input type="text" name="title" class="form-control @error('title') is-invalid @enderror"
                                       value="{{ old('title', $settings->title) }}" placeholder="My Awesome Website">
                                @error('title')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">{{ __('Website URL') }}</label>
                                <input type="url" name="url" class="form-control @error('url') is-invalid @enderror"
                                       value="{{ old('url', $settings->url) }}" placeholder="https://example.com">
                                @error('url')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12">
                                <label class="form-label">{{ __('Website Description') }}</label>
                                <textarea name="website_description" rows="3" class="form-control @error('website_description') is-invalid @enderror"
                                          placeholder="{{ __('Used for SEO and meta description...') }}">{{ old('website_description', $settings->website_description) }}</textarea>
                                @error('website_description')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12">
                                <label class="form-label">{{ __('Keywords') }} <small class="text-muted">(comma separated)</small></label>
                                <input type="text" name="key_words" class="form-control @error('key_words') is-invalid @enderror"
                                       value="{{ old('key_words', $settings->key_words) }}"
                                       placeholder="construction, architecture, design, jordan">
                                @error('key_words')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- Contact Info -->
                        <div class="row g-4 mb-5">
                            <div class="col-12">
                                <h6 class="text-success fw-bold mb-3">
                                    <i class="fas fa-address-book me-2"></i>{{ __('Contact Information') }}
                                </h6>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">{{ __('Email') }}</label>
                                <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                                       value="{{ old('email', $settings->email) }}" placeholder="info@example.com">
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">{{ __('Contact Email') }}</label>
                                <input type="email" name="contact_email" class="form-control @error('contact_email') is-invalid @enderror"
                                       value="{{ old('contact_email', $settings->contact_email) }}" placeholder="contact@example.com">
                                @error('contact_email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">{{ __('Careers Email') }}</label>
                                <input type="email" name="carrers_email" class="form-control @error('carrers_email') is-invalid @enderror"
                                       value="{{ old('carrers_email', $settings->carrers_email) }}" placeholder="careers@example.com">
                                @error('carrers_email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">{{ __('Fax') }}</label>
                                <input type="text" name="fax" class="form-control @error('fax') is-invalid @enderror"
                                       value="{{ old('fax', $settings->fax) }}" placeholder="+962 6 1234567">
                                @error('fax')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12">
                                <label class="form-label">{{ __('Address') }}</label>
                                <textarea name="address" rows="2" class="form-control @error('address') is-invalid @enderror"
                                          placeholder="{{ __('Amman, Jordan - King Hussein St...') }}">{{ old('address', $settings->address) }}</textarea>
                                @error('address')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- Phone Numbers (Dynamic) -->
                        <div class="mb-5">
                            <h6 class="text-success fw-bold mb-3">
                                <i class="fas fa-phone me-2"></i>{{ __('Phone Numbers') }} <small class="text-muted">(up to 5)</small>
                            </h6>
                            <div id="phone-container">
                                @foreach(old('phone', $phones ?? []) as $index => $phone)
                                    <div class="input-group mb-2 phone-row">
                                        <input type="text" name="phone[]" class="form-control @error("phone.$index") is-invalid @enderror"
                                               value="{{ $phone }}" placeholder="+962 79 123 4567">
                                        <button type="button" class="btn btn-outline-danger remove-phone" @if($loop->first) disabled @endif>
                                            <i class="fas fa-trash"></i>
                                        </button>
                                        @error("phone.$index")
                                            <div class="invalid-feedback d-block">{{ $message }}</div>
                                        @enderror
                                    </div>
                                @endforeach
                            </div>
                            <button type="button" class="btn btn-outline-success btn-sm" id="add-phone">
                                <i class="fas fa-plus me-1"></i> {{ __('Add Phone') }}
                            </button>
                        </div>

                        <!-- Social Media -->
                        <div class="row g-4 mb-5">
                            <div class="col-12">
                                <h6 class="text-success fw-bold mb-3">
                                    <i class="fas fa-share-alt me-2"></i>{{ __('Social Media') }}
                                </h6>
                            </div>

                            @php
                                $socials = [
                                    'facebook'   => 'Facebook',
                                    'instagram'  => 'Instagram',
                                    'linkedin'   => 'LinkedIn',
                                    'watsapp'    => 'WhatsApp',
                                ];
                            @endphp

                            @foreach($socials as $key => $label)
                                <div class="col-md-6">
                                    <label class="form-label">
                                        <i class="fab fa-{{ strtolower(str_replace([' ', 'WhatsApp'], ['', 'whatsapp'], $label)) }} me-1"></i>
                                        {{ __($label) }}
                                    </label>
                                    <input type="url" name="{{ $key }}" class="form-control @error($key) is-invalid @enderror"
                                           value="{{ old($key, $settings->{$key}) }}"
                                           placeholder="https://{{ strtolower($label) }}.com/yourpage">
                                    @error($key)
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            @endforeach
                        </div>

                        <!-- Logo Upload -->
                        <div class="row g-4 mb-5">
                            <div class="col-12">
                                <h6 class="text-success fw-bold mb-3">
                                    <i class="fas fa-image me-2"></i>{{ __('Logo') }}
                                </h6>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">{{ __('Upload Logo') }} <small class="text-muted">(PNG, JPG, SVG - max 2MB)</small></label>
                                <input type="file" name="logo" class="form-control @error('logo') is-invalid @enderror" accept="image/*">
                                @error('logo')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                @if($settings->logo && file_exists(public_path($settings->logo)))
                                    <div class="border rounded-3 p-3 bg-light text-center">
                                        <img src="{{ asset($settings->logo) }}" alt="Current Logo" class="img-fluid" style="max-height: 80px;">
                                        <div class="mt-2">
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" name="remove_logo" value="1" id="removeLogo">
                                                <label class="form-check-label text-danger" for="removeLogo">
                                                    {{ __('Remove Logo') }}
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                @else
                                    <div class="border rounded-3 p-5 bg-light text-center text-muted">
                                        <i class="fas fa-image fa-3x mb-2"></i>
                                        <p class="mb-0 small">{{ __('No logo uploaded') }}</p>
                                    </div>
                                @endif
                            </div>
                        </div>

                        <!-- Locations (Dynamic) -->
                        <div class="mb-5">
                            <h6 class="text-success fw-bold mb-3">
                                <i class="fas fa-map-marker-alt me-2"></i>{{ __('Office Locations') }}
                            </h6>
                            <div id="locations-container">
                                @if(old('locations') || $settings->locations)
                                    @foreach(old('locations', $settings->locations ?? []) as $index => $loc)
                                        <div class="card mb-3 location-row">
                                            <div class="card-body">
                                                <div class="row g-3">
                                                    <div class="col-md-4">
                                                        <label class="form-label">{{ __('Location Name') }}</label>
                                                        <input type="text" name="locations[{{ $index }}][name]" class="form-control"
                                                               value="{{ $loc['name'] ?? '' }}" placeholder="Main Office">
                                                    </div>
                                                    <div class="col-md-4">
                                                        <label class="form-label">{{ __('Address') }}</label>
                                                        <input type="text" name="locations[{{ $index }}][address]" class="form-control"
                                                               value="{{ $loc['address'] ?? '' }}" placeholder="Amman, Jordan">
                                                    </div>
                                                    <div class="col-md-2">
                                                        <label class="form-label">{{ __('Lat') }}</label>
                                                        <input type="text" name="locations[{{ $index }}][lat]" class="form-control"
                                                               value="{{ $loc['lat'] ?? '' }}" placeholder="31.9539">
                                                    </div>
                                                    <div class="col-md-2">
                                                        <label class="form-label">{{ __('Lng') }}</label>
                                                        <input type="text" name="locations[{{ $index }}][lng]" class="form-control"
                                                               value="{{ $loc['lng'] ?? '' }}" placeholder="35.9108">
                                                    </div>
                                                </div>
                                                <div class="mt-3 text-end">
                                                    <button type="button" class="btn btn-sm btn-outline-danger remove-location">
                                                        <i class="fas fa-trash"></i> {{ __('Remove') }}
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                @endif
                            </div>
                            <button type="button" class="btn btn-outline-success btn-sm" id="add-location">
                                <i class="fas fa-plus me-1"></i> {{ __('Add Location') }}
                            </button>
                        </div>

                        <!-- Submit -->
                        <div class="text-end">
                            <button type="submit" class="btn btn-success px-5">
                                <i class="fas fa-save me-2"></i>{{ __('Save Settings') }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    let phoneIndex = {{ count(old('phone', $phones ?? [])) }};
    let locationIndex = {{ count(old('locations', $settings->locations ?? [])) }};

    // Add Phone
    document.getElementById('add-phone').addEventListener('click', function () {
        if (phoneIndex >= 5) {
            alert('{{ __("Maximum 5 phone numbers allowed.") }}');
            return;
        }

        const container = document.getElementById('phone-container');
        const div = document.createElement('div');
        div.className = 'input-group mb-2 phone-row';
        div.innerHTML = `
            <input type="text" name="phone[]" class="form-control" placeholder="+962 79 123 4567">
            <button type="button" class="btn btn-outline-danger remove-phone">
                <i class="fas fa-trash"></i>
            </button>
        `;
        container.appendChild(div);
        phoneIndex++;
        attachRemovePhoneEvents();
    });

    // Remove Phone
    function attachRemovePhoneEvents() {
        document.querySelectorAll('.remove-phone').forEach(btn => {
            btn.onclick = function () {
                if (document.querySelectorAll('.phone-row').length > 1) {
                    this.closest('.phone-row').remove();
                }
            };
        });
    }
    attachRemovePhoneEvents();

    // Add Location
    document.getElementById('add-location').addEventListener('click', function () {
        const container = document.getElementById('locations-container');
        const div = document.createElement('div');
        div.className = 'card mb-3 location-row';
        div.innerHTML = `
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label">{{ __('Location Name') }}</label>
                        <input type="text" name="locations[${locationIndex}][name]" class="form-control" placeholder="Branch Office">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">{{ __('Address') }}</label>
                        <input type="text" name="locations[${locationIndex}][address]" class="form-control" placeholder="Irbid, Jordan">
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">{{ __('Lat') }}</label>
                        <input type="text" name="locations[${locationIndex}][lat]" class="form-control" placeholder="32.5568">
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">{{ __('Lng') }}</label>
                        <input type="text" name="locations[${locationIndex}][lng]" class="form-control" placeholder="35.8479">
                    </div>
                </div>
                <div class="mt-3 text-end">
                    <button type="button" class="btn btn-sm btn-outline-danger remove-location">
                        <i class="fas fa-trash"></i> {{ __('Remove') }}
                    </button>
                </div>
            </div>
        `;
        container.appendChild(div);
        locationIndex++;
        attachRemoveLocationEvents();
    });

    // Remove Location
    function attachRemoveLocationEvents() {
        document.querySelectorAll('.remove-location').forEach(btn => {
            btn.onclick = function () {
                this.closest('.location-row').remove();
            };
        });
    }
    attachRemoveLocationEvents();

    // Auto-fill Lat/Lng from Address (optional enhancement)
    document.querySelectorAll('input[name*="address"]').forEach(input => {
        input.addEventListener('blur', function () {
            const address = this.value;
            const latInput = this.closest('.row').querySelector('input[name*="lat"]');
            const lngInput = this.closest('.row').querySelector('input[name*="lng"]');

            if (address && !latInput.value && !lngInput.value) {
                // You can integrate Google Maps Geocoding API here
                // For now, just a placeholder
                console.log('Geocode:', address);
            }
        });
    });
});
</script>

<style>
    .card { transition: all 0.3s ease; }
    .card:hover { transform: translateY(-2px); box-shadow: 0 10px 25px rgba(0,0,0,0.1)!important; }
    .form-label { font-weight: 600; color: #2c3e50; }
    .input-group { max-width: 100%; }
    .phone-row, .location-row { transition: all 0.2s ease; }
    .phone-row:hover, .location-row:hover { background: #f8f9fa; }
    .invalid-feedback { font-size: 0.875em; }
</style>
@endsection
