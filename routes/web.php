<?php

use Illuminate\Support\Facades\Route;
use Laravel\Fortify\Features;
use Livewire\Volt\Volt;

Volt::route('/', 'frontend.home.index')->name('home');
Volt::route('/basvur', 'frontend.home.application')->name('application');
Volt::route('/hakkimizda', 'frontend.home.about-us')->name('about-us');
Volt::route('/universiteler', 'frontend.home.universities-page')->name('universities');
Volt::route('/universiteler/{slug}', 'frontend.home.university-detail')->name('university-detail');
Volt::route('/sss', 'frontend.home.faqs-page')->name('faqs');

Volt::route('/yonetim-kurulu', 'frontend.home.management-directors')->name('management-directors');
Volt::route('/urunler', 'frontend.home.products')->name('products');
Route::redirect('/urunlerimiz', '/urunler', 301);
Volt::route('/odeme', 'frontend.home.payment')->name('payment');
Route::post('/odeme/iyzico/callback', \App\Http\Controllers\PaymentCallbackController::class)->name('payment.callback');
Volt::route('/urun-tanitimi', 'frontend.urun-tanitimi')->name('urun-tanitimi');

Volt::route('/urunler/{slug}', 'frontend.home.product-detail')->name('product-detail');
Route::get('/sitemap.xml', function () {
    $universities = \App\Models\University::all();
    $products = \App\Models\Product::active()->get();
    $pages = [
        route('home'),
        route('application'),
        route('about-us'),
        route('universities'),
        route('faqs'),

        route('management-directors'),
        route('products'),
        route('tanitimlarimiz'),
    ];

    return response()->view('sitemap', [
        'universities' => $universities,
        'products' => $products,
        'pages' => $pages
    ])->header('Content-Type', 'application/xml; charset=UTF-8');
})->name('sitemap');

Route::get('/robots.txt', function () {
    return response("User-agent: *\nDisallow: /admin\nDisallow: /livewire/\nDisallow: /api/\n\nSitemap: ".route('sitemap')."\n")
        ->header('Content-Type', 'text/plain; charset=UTF-8');
});

Route::middleware(['auth'])->group(function () {
    Volt::route('hesabim', 'frontend.dashboard')->name('dashboard');
    Route::redirect('settings', 'settings/profile');

    Volt::route('settings/profile', 'settings.profile')->name('profile.edit');
    Volt::route('settings/password', 'settings.password')->name('user-password.edit');
    Volt::route('settings/appearance', 'settings.appearance')->name('appearance.edit');

    Volt::route('settings/two-factor', 'settings.two-factor')
        ->middleware(
            (Features::canManageTwoFactorAuthentication()
                    && Features::optionEnabled(Features::twoFactorAuthentication(), 'confirmPassword'))
                ? ['password.confirm']
                : []
        )
        ->name('two-factor.show');
});

Volt::route('/tanitimlarimiz', 'tanitimlarimiz')->name('tanitimlarimiz');

// Fallback Redirects
Route::redirect('/home', '/hesabim');
Route::redirect('/admin', '/admin/dashboard');

// Custom Flux Admin Panel Routes
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Volt::route('/dashboard', 'admin.dashboard')->name('dashboard');
    
    // Products
    Volt::route('/products', 'admin.products.index')->name('products.index');
    Volt::route('/products/create', 'admin.products.form')->name('products.create');
    Volt::route('/products/{product}/edit', 'admin.products.form')->name('products.edit');

    // Categories
    Volt::route('/categories', 'admin.categories.index')->name('categories.index');
    Volt::route('/categories/create', 'admin.categories.form')->name('categories.create');
    Volt::route('/categories/{category}/edit', 'admin.categories.form')->name('categories.edit');

    // Orders
    Volt::route('/orders', 'admin.orders.index')->name('orders.index');
    Volt::route('/orders/{order}', 'admin.orders.show')->name('orders.show');
    
    // Applications (Randevular)
    Volt::route('/applications', 'admin.applications.index')->name('applications.index');

    // Users (Müşteriler)
    Volt::route('/users', 'admin.users.index')->name('users.index');

    // Slides (Ana Sayfa Bannerları)
    Volt::route('/slides', 'admin.slides.index')->name('slides.index');
    Volt::route('/slides/create', 'admin.slides.form')->name('slides.create');
    Volt::route('/slides/{slide}/edit', 'admin.slides.form')->name('slides.edit');

    // Universities (Kurumsal/Okullar)
    Volt::route('/universities', 'admin.universities.index')->name('universities.index');
    Volt::route('/universities/create', 'admin.universities.form')->name('universities.create');
    Volt::route('/universities/{university}/edit', 'admin.universities.form')->name('universities.edit');

    // Phase 2 features (Ayarlar, SSS, vb.)
    Volt::route('/settings', 'admin.settings.index')->name('settings.index');
    Volt::route('/faqs', 'admin.faqs.index')->name('faqs.index');
    Volt::route('/testimonials', 'admin.testimonials.index')->name('testimonials.index');
    Volt::route('/designs', 'admin.designs.index')->name('designs.index');
    Volt::route('/contacts', 'admin.contacts.index')->name('contacts.index');
});


\Illuminate\Support\Facades\Route::view('/microservices', 'microservices')->name('microservices.store');
