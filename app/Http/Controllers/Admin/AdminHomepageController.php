<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\Client;
use Illuminate\Support\Facades\DB;

class AdminHomepageController extends Controller
{
    public function index()
    {
        // Get the logged-in user
        $user = Auth::user();


        return view('admin.homepage', compact(
            'user',

        ));
    }
}
