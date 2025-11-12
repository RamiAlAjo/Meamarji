<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\WebsiteSetting;

class FrontContactController extends Controller
{
    public function index()
    {
        $heroSlides = \App\Models\HeroSlide::where('is_active', true)
                        ->orderBy('order')
                        ->get();

        $settings = WebsiteSetting::first();

        // Use accessors → get processed arrays
        $phones     = $settings?->phone ?? ['+962 79112559'];           // array
        $firstPhone = $phones[0] ?? '';
        $cleanPhone = preg_replace('/[^0-9+]/', '', $firstPhone);

        $locations  = $settings?->locations ?? [];                     // array of locations
        $primary    = $settings?->primary_location;                    // first location
        $lat        = $primary['lat']  ?? 31.956578;
        $lng        = $primary['lng']  ?? 35.889234;
        $locName    = $primary['name'] ?? __('Our Office');
        $locAddr    = $primary['address'] ?? ($settings?->address ?? 'Amman, Jordan');

        $email      = $settings?->contact_email ?? $settings?->email ?? 'mamarji.cons@gmail.com';

        $social = array_filter([
            'facebook'  => $settings?->facebook,
            'instagram' => $settings?->instagram,
            'twitter'   => $settings?->twitter,
            'youtube'   => $settings?->youtube,
            'linkedin'  => $settings?->linkedin,
            'tiktok'    => $settings?->tiktok,
        ]);

        $locale     = app()->getLocale();
        $isArabic   = $locale === 'ar';
        $dir        = $isArabic ? 'rtl' : 'ltr';

        return view('front.contact', compact(
            'heroSlides',
            'phones', 'firstPhone', 'cleanPhone',
            'locations', 'primary', 'lat', 'lng', 'locName', 'locAddr',
            'email', 'social',
            'locale', 'isArabic', 'dir'
        ));
    }
}