<?php

use App\Http\Controllers\Admin\HeroSlideController;
use App\Http\Controllers\AdminAuthController;
use App\Models\HeroSlide;
use App\Support\Clinic;
use Illuminate\Support\Facades\Route;

$publicPageData = function (string $pageKey): array {
    $locale = Clinic::locale();

    return [
        'locale' => $locale,
        'copy' => config("translations.$locale"),
        'heroSlides' => HeroSlide::query()
            ->where('page_key', $pageKey)
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get(),
    ];
};

Route::get('/', function () use ($publicPageData) {
    return view('home', $publicPageData('home'));
})->name('home');

Route::get('/admin/login', [AdminAuthController::class, 'showAdminLogin'])->name('admin.login');
Route::post('/admin/login', [AdminAuthController::class, 'authenticateAdmin'])
    ->middleware('throttle:admin-login')
    ->name('admin.authenticate');
Route::post('/admin/logout', [AdminAuthController::class, 'destroy'])
    ->middleware(['auth', 'admin.access:admin'])
    ->name('admin.logout');

Route::get('/superadmin/login', [AdminAuthController::class, 'showSuperadminLogin'])->name('superadmin.login');
Route::post('/superadmin/login', [AdminAuthController::class, 'authenticateSuperadmin'])
    ->middleware('throttle:admin-login')
    ->name('superadmin.authenticate');
Route::post('/superadmin/logout', [AdminAuthController::class, 'destroy'])
    ->middleware(['auth', 'admin.access:superadmin'])
    ->name('superadmin.logout');

Route::middleware(['auth', 'admin.access:admin'])->group(function () {
    Route::get('/admin/dashboard', [HeroSlideController::class, 'index'])->name('admin.dashboard');
});

Route::middleware(['auth', 'admin.access:superadmin'])->group(function () {
    Route::get('/superadmin/dashboard', [HeroSlideController::class, 'index'])->name('superadmin.dashboard');
});

Route::middleware(['auth', 'admin.access:admin,superadmin'])
    ->prefix('admin/hero-slides')
    ->name('admin.hero-slides.')
    ->group(function () {
        Route::get('/', [HeroSlideController::class, 'index'])->name('index');
        Route::post('/', [HeroSlideController::class, 'store'])->name('store');
        Route::delete('/{heroSlide}', [HeroSlideController::class, 'destroy'])->name('destroy');
    });

Route::get('/about', function () use ($publicPageData) {
    return view('about', $publicPageData('about'));
})->name('about');

Route::get('/locale/{locale}', function (string $locale) {
    if (in_array($locale, ['en', 'pl'], true)) {
        session(['locale' => $locale]);
    }

    return redirect()->back();
})->name('locale.switch');

foreach ([
    '/staff' => 'staff',
    '/privacy' => 'privacy',
    '/safeguarding' => 'safeguarding',
] as $path => $pageKey) {
    Route::get($path, function () use ($publicPageData, $pageKey) {
        return view('coming-soon', $publicPageData($pageKey));
    })->name(ltrim($path, '/'));
}

foreach ([
    '/services' => 'services',
    '/volunteering' => 'volunteering',
    '/impact' => 'impact',
    '/news' => 'news',
    '/contact' => 'contact',
    '/donate' => 'donate',
] as $path => $view) {
    Route::get($path, function () use ($publicPageData, $view) {
        return view($view, $publicPageData($view));
    })->name(ltrim($path, '/'));
}
