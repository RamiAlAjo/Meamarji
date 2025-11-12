<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Client;
use Illuminate\Http\Request;

class FrontClientController extends Controller
{
    /**
     * Display the list of clients on the front page.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        // Fetch clients ordered by sort_order (and fallback to ID)
        $clients = Client::ordered()->get();

        // Optional: Add page metadata
        $pageTitle = __('our_clients'); // Uses translation file
        $bannerTitle = app()->getLocale() === 'ar' ? 'عملاؤنا' : 'Our Clients';


        $heroSlides = \App\Models\HeroSlide::where('is_active', true)
                    ->orderBy('order')
                    ->get();

        return view('front.clients', compact('clients', 'pageTitle', 'bannerTitle','heroSlides'));
    }
}
