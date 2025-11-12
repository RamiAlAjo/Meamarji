<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Front\FrontContactController;
use App\Http\Controllers\Front\FrontHomeController;
use App\Http\Controllers\Front\FrontAboutController;
use App\Http\Controllers\Front\FrontProjectController;
use App\Http\Controllers\Front\FrontMediaController;
use App\Http\Controllers\Admin\AdminHomepageController;
use App\Http\Controllers\Admin\AdminHeroSlideController;
use App\Http\Controllers\Admin\AdminWebsiteSettingController;
use App\Http\Controllers\Admin\AdminOurMissionWithStatsController;
use App\Http\Controllers\Admin\AdminAboutUsController;
use App\Http\Controllers\Admin\AdminAboutSectionController;
use App\Http\Controllers\Admin\AdminAboutBannerSectionController;
use App\Http\Controllers\Admin\AdminCategoryController;
use App\Http\Controllers\Admin\AdminProjectController;
use App\Http\Controllers\Admin\AdminClientController;
use App\Http\Controllers\Front\FrontClientController;
use App\Http\Controllers\Admin\AdminPortfolioController;
use App\Http\Controllers\Admin\AdminGalleryController;
use App\Http\Controllers\Admin\AdminImagesController;
use App\Http\Controllers\Admin\AdminVideoAlbumController;
use App\Http\Controllers\Admin\AdminVideoGalleryController;
use App\Http\Controllers\Admin\AdminServicesController;
use App\Http\Controllers\Front\FrontPortfolioController;
use Illuminate\Support\Facades\Route;
use App\Http\Middleware\SetLocale;

Route::middleware(['web', SetLocale::class])->group(function () {

    // ----------------------------
    // Language Switching Route
    // ----------------------------
    Route::get('lang/{locale}', function ($locale) {
        if (in_array($locale, ['en', 'ar'])) {
            session(['locale' => $locale]);
            app()->setLocale($locale);
        }
        return redirect()->back();
    })->name('change.language');

    // ----------------------------
    // Front Routes
    // ----------------------------
    Route::get('/', [FrontHomeController::class, 'index'])->name('home');
    Route::resource('contact', FrontContactController::class);
    Route::resource('about', FrontAboutController::class);
    Route::resource('project', FrontProjectController::class);
    Route::resource('media', FrontMediaController::class);
    Route::resource('client', FrontClientController::class);
    Route::resource('portfolios', FrontPortfolioController::class);

    // ----------------------------
    // Breeze Authentication Routes
    // ----------------------------
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->middleware(['auth', 'verified'])->name('dashboard');

    Route::middleware('auth')->group(function () {
        Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
        Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
        Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    });

    // ----------------------------
    // Admin Routes
    // ----------------------------
    Route::prefix('admin')->name('admin.')->middleware('auth')->group(function () {

        // Admin Settings
        Route::resource('setting', AdminWebsiteSettingController::class);

        // Admin Homepage & Hero Slides
        Route::resource('homepage', AdminHomepageController::class);
        Route::resource('hero_slides', AdminHeroSlideController::class);

        // Admin Mission, About & Sections
        Route::resource('our_mission', AdminOurMissionWithStatsController::class);
        Route::resource('about_us', AdminAboutUsController::class);
        Route::resource('about_section', AdminAboutSectionController::class);
        Route::resource('about_banner_section', AdminAboutBannerSectionController::class);

        // Admin Projects & Services
        Route::resource('project', AdminProjectController::class);
        Route::resource('services', AdminServicesController::class);
        Route::post('services/reorder', [AdminServicesController::class, 'reorder'])
             ->name('services.reorder');
        Route::post('services/{service}/toggle', [AdminServicesController::class, 'toggleActive'])
             ->name('services.toggle');

        // Project image deletion
        Route::post('projects/{project}/delete-image', [AdminProjectController::class, 'deleteImage'])
             ->name('project.deleteImage');

        // Admin Category & Client
        Route::resource('category', AdminCategoryController::class);
        Route::resource('client', AdminClientController::class);

        // Admin Portfolio & Gallery
        Route::resource('portfolios', AdminPortfolioController::class);
        Route::resource('gallery', AdminGalleryController::class);

        // Admin Images & Video Management
        Route::resource('images', AdminImagesController::class);
        Route::resource('video-albums', AdminVideoAlbumController::class)->names('admin.video-albums');
        Route::resource('video-gallery', AdminVideoGalleryController::class)
            ->parameters(['video-gallery' => 'video'])   // <-- THIS LINE
            ->names('admin.video-gallery');
    });

    // ----------------------------
    // Auth Routes
    // ----------------------------
    require __DIR__ . '/auth.php';
});