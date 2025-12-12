<?php

use App\Http\Controllers\Admin\BrandController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\ContactController;
use App\Http\Controllers\Admin\ContractController;
use App\Http\Controllers\Admin\HomeSettingsController;
use App\Http\Controllers\Admin\MaintenanceAppointmentController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\SettingsController;
use App\Http\Controllers\Admin\SlideController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\HomeController;
// Admin Controllers
use App\Http\Controllers\MaintenanceRequestController;
use App\Http\Controllers\ShopController;
use App\Http\Controllers\UserController;
use App\Http\Middleware\AuthAdmin;
use App\Http\Middleware\CheckUserStatus;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Redirect user from root path (/) to default locale (e.g., /en)
Route::get('/', function () {
    // You can change 'en' to 'ar' to make Arabic the default language
    return redirect(config('app.fallback_locale', 'en'));
});

// This group activates the full locale system
Route::group(['prefix' => '{locale}'], function () {
    Auth::routes(['register' => false]);

    // =================================================================
    //  PUBLIC ROUTES
    // =================================================================
    Route::get('/', [HomeController::class, 'index'])->name('home.index');
    Route::get('/solutions', [ShopController::class, 'index'])->name('shop.index');
    Route::get('/solutions/{product_slug}', [ShopController::class, 'product_details'])->name('shop.product.details');
    Route::get('/solutions/documents/{document}/download', [ShopController::class, 'downloadDocument'])->name('shop.document.download');

    Route::get('/about-us', [HomeController::class, 'about'])->name('about.us');
    Route::get('/contact-us', [HomeController::class, 'contact'])->name('home.contact');
    Route::post('/contact/store', [HomeController::class, 'contact_store'])->name('home.contact.store');
    Route::get('/search', [HomeController::class, 'search'])->name('home.search');
    Route::get('/services/{slug}', [UserController::class, 'servicePage'])->name('services.page');

    // =================================================================
    //  AUTHENTICATED CUSTOMER ROUTES
    // =================================================================
    Route::middleware(['auth', CheckUserStatus::class])->prefix('user')->name('user.')->group(function () {
        Route::get('/dashboard/{contract?}', [UserController::class, 'index'])->name('index');
        Route::get('/orders', [UserController::class, 'orders'])->name('orders');
        Route::get('/orders/{order_id}/details', [UserController::class, 'order_details'])->name('order.details');
        Route::put('/orders/cancel-order', [UserController::class, 'order_cancel'])->name('order.cancel');
        Route::post('/maintenance-requests', [MaintenanceRequestController::class, 'store'])->name('maintenance.request.store');
        Route::patch('/maintenance-appointments/{appointment}/confirm', [MaintenanceRequestController::class, 'confirm'])->name('maintenance.request.confirm');
        Route::get('/contracts', [UserController::class, 'contracts'])->name('contracts');
        Route::get('/account-details', [UserController::class, 'accountDetails'])->name('account.details');
        Route::put('/account-details/profile', [UserController::class, 'updateProfile'])->name('account.profile.update');
        Route::put('/account-details/password', [UserController::class, 'updatePassword'])->name('account.password.update');
        Route::get('/reports/{report}/download', [UserController::class, 'downloadReport'])->name('report.download');
        Route::get('/reports', [UserController::class, 'reports'])->name('reports');

    });

    // =================================================================
    //  ADMIN ROUTES
    // =================================================================
    Route::middleware(['auth', AuthAdmin::class, CheckUserStatus::class])->prefix('admin')->name('admin.')->group(function () {
        Route::get('/', [AdminController::class, 'index'])->name('index');
        Route::get('/notifications/count', [AdminController::class, 'getNotificationCounts'])->name('notifications.count');
        Route::resource('users', AdminUserController::class);
        Route::put('users/{user}/toggle-status', [AdminUserController::class, 'toggleStatus'])->name('users.toggle-status');
        Route::resource('contracts', ContractController::class)->except(['create', 'store', 'show']);
        Route::resource('reports', ReportController::class);
        Route::get('/users/{user}/contracts/create', [ContractController::class, 'create'])->name('contracts.create');
        Route::post('/users/{user}/contracts', [ContractController::class, 'store'])->name('contracts.store');
        Route::resource('maintenance-appointments', MaintenanceAppointmentController::class)->except(['create', 'store', 'show']);
        Route::get('/contracts/{contract}/maintenance-appointments/create', [MaintenanceAppointmentController::class, 'create'])->name('contracts.maintenance-appointments.create');
        Route::post('/contracts/{contract}/maintenance-appointments', [MaintenanceAppointmentController::class, 'store'])->name('contracts.maintenance-appointments.store');
        // Brand Routes
        Route::get('/brands', [BrandController::class, 'index'])->name('brands');
        Route::get('/brand/add', [BrandController::class, 'create'])->name('brand.add');
        Route::post('/brand/store', [BrandController::class, 'store'])->name('brand.store');
        Route::get('/brand/edit/{id}', [BrandController::class, 'edit'])->name('brand.edit');
        Route::put('/brand/update', [BrandController::class, 'update'])->name('brand.update');
        Route::delete('/brand/{id}/delete', [BrandController::class, 'destroy'])->name('brand.delete');
        Route::prefix('settings')->name('settings.')->group(function () {
            Route::get('/account', [SettingsController::class, 'account'])->name('account');
            Route::put('/account/profile', [SettingsController::class, 'updateProfile'])->name('account.profile.update');
            Route::put('/account/password', [SettingsController::class, 'updatePassword'])->name('account.password.update');
        });
        // Category Routes
        Route::get('/categories', [CategoryController::class, 'index'])->name('categories');
        Route::get('/category/add', [CategoryController::class, 'create'])->name('category.add');
        Route::post('/category/store', [CategoryController::class, 'store'])->name('category.store');
        Route::get('/category/edit/{id}', [CategoryController::class, 'edit'])->name('category.edit');
        Route::put('/category/update', [CategoryController::class, 'update'])->name('category.update');
        Route::delete('/category/{id}/delete', [CategoryController::class, 'destroy'])->name('category.delete');
        // Product Routes
        Route::get('/products', [ProductController::class, 'index'])->name('products');
        Route::get('/product/add', [ProductController::class, 'create'])->name('product.add');
        Route::post('/product/store', [ProductController::class, 'store'])->name('product.store');
        Route::get('/product/edit/{id}', [ProductController::class, 'edit'])->name('product.edit');
        Route::put('/product/update/{id}', [ProductController::class, 'update'])->name('product.update');
        Route::delete('/product/delete/{id}', [ProductController::class, 'destroy'])->name('product.delete');
        Route::post('/products/upload-temp', [ProductController::class, 'uploadTempFile'])->name('product.upload.temp');
        Route::delete('/products/delete-temp', [ProductController::class, 'deleteTempFile'])->name('product.delete.temp');
        Route::get('/products/load-file', [ProductController::class, 'loadProductFile'])->name('product.load.file');
        // Coupons Routes - Removed (not in use)
        Route::get('/orders', [AdminController::class, 'orders'])->name('orders');
        Route::get('/order/{order_id}/details', [AdminController::class, 'order_details'])->name('order.details');
        Route::put('/order/update-status', [AdminController::class, 'update_order_status'])->name('order.status.update');
        Route::get('/orders/search', [AdminController::class, 'search_order'])->name('orders.search');
        // Slide Routes
        Route::get('/slides', [SlideController::class, 'index'])->name('slides');
        Route::get('/slide/add', [SlideController::class, 'create'])->name('slide.add');
        Route::post('/slide/store', [SlideController::class, 'store'])->name('slide.store');
        Route::get('/slide/edit/{id}', [SlideController::class, 'edit'])->name('slide.edit');
        Route::put('/slide/update', [SlideController::class, 'update'])->name('slide.update');
        Route::delete('/slide/{id}/delete', [SlideController::class, 'destroy'])->name('slide.delete');

        // Home Settings Routes
        Route::prefix('home-settings')->name('home-settings.')->group(function () {
            Route::get('/', [HomeSettingsController::class, 'index'])->name('index');

            // Hero
            Route::get('/hero', [HomeSettingsController::class, 'hero'])->name('hero');
            Route::put('/hero', [HomeSettingsController::class, 'heroUpdate'])->name('hero.update');
            Route::delete('/hero', [HomeSettingsController::class, 'heroReset'])->name('hero.reset');

            // Why Choose Us
            Route::get('/why-choose-us', [HomeSettingsController::class, 'whyChooseUs'])->name('why-choose-us');
            Route::post('/why-choose-us', [HomeSettingsController::class, 'whyChooseUsStore'])->name('why-choose-us.store');
            Route::get('/why-choose-us/{id}/edit', [HomeSettingsController::class, 'whyChooseUsEdit'])->name('why-choose-us.edit');
            Route::put('/why-choose-us/{id}', [HomeSettingsController::class, 'whyChooseUsUpdate'])->name('why-choose-us.update');
            Route::delete('/why-choose-us/{id}', [HomeSettingsController::class, 'whyChooseUsDestroy'])->name('why-choose-us.destroy');
            Route::delete('/why-choose-us', [HomeSettingsController::class, 'whyChooseUsReset'])->name('why-choose-us.reset');

            // Services
            Route::get('/services', [HomeSettingsController::class, 'services'])->name('services');
            Route::post('/services', [HomeSettingsController::class, 'servicesStore'])->name('services.store');
            Route::get('/services/{id}/edit', [HomeSettingsController::class, 'servicesEdit'])->name('services.edit');
            Route::put('/services/{id}', [HomeSettingsController::class, 'servicesUpdate'])->name('services.update');
            Route::delete('/services/{id}', [HomeSettingsController::class, 'servicesDestroy'])->name('services.destroy');
            Route::delete('/services', [HomeSettingsController::class, 'servicesReset'])->name('services.reset');

            // Testimonials
            Route::get('/testimonials', [HomeSettingsController::class, 'testimonials'])->name('testimonials');
            Route::post('/testimonials', [HomeSettingsController::class, 'testimonialsStore'])->name('testimonials.store');
            Route::get('/testimonials/{id}/edit', [HomeSettingsController::class, 'testimonialsEdit'])->name('testimonials.edit');
            Route::put('/testimonials/{id}', [HomeSettingsController::class, 'testimonialsUpdate'])->name('testimonials.update');
            Route::delete('/testimonials/{id}', [HomeSettingsController::class, 'testimonialsDestroy'])->name('testimonials.destroy');
            Route::delete('/testimonials', [HomeSettingsController::class, 'testimonialsReset'])->name('testimonials.reset');

            // News
            Route::get('/news', [HomeSettingsController::class, 'news'])->name('news');
            Route::post('/news', [HomeSettingsController::class, 'newsStore'])->name('news.store');
            Route::get('/news/{id}/edit', [HomeSettingsController::class, 'newsEdit'])->name('news.edit');
            Route::put('/news/{id}', [HomeSettingsController::class, 'newsUpdate'])->name('news.update');
            Route::delete('/news/{id}', [HomeSettingsController::class, 'newsDestroy'])->name('news.destroy');
            Route::delete('/news', [HomeSettingsController::class, 'newsReset'])->name('news.reset');

            // Location
            Route::get('/location', [HomeSettingsController::class, 'location'])->name('location');
            Route::put('/location', [HomeSettingsController::class, 'locationUpdate'])->name('location.update');
            Route::delete('/location', [HomeSettingsController::class, 'locationReset'])->name('location.reset');

            // Stats
            Route::get('/stats', [HomeSettingsController::class, 'stats'])->name('stats');
            Route::post('/stats', [HomeSettingsController::class, 'statsStore'])->name('stats.store');
            Route::get('/stats/{id}/edit', [HomeSettingsController::class, 'statsEdit'])->name('stats.edit');
            Route::put('/stats/{id}', [HomeSettingsController::class, 'statsUpdate'])->name('stats.update');
            Route::delete('/stats/{id}', [HomeSettingsController::class, 'statsDestroy'])->name('stats.destroy');
            Route::delete('/stats', [HomeSettingsController::class, 'statsReset'])->name('stats.reset');

            // CTA
            Route::get('/cta', [HomeSettingsController::class, 'cta'])->name('cta');
            Route::put('/cta', [HomeSettingsController::class, 'ctaUpdate'])->name('cta.update');
            Route::delete('/cta', [HomeSettingsController::class, 'ctaReset'])->name('cta.reset');
        });

        // Login Page Settings Routes
        Route::prefix('login-settings')->name('login-settings.')->group(function () {
            Route::get('/', [HomeSettingsController::class, 'login'])->name('index');
            Route::put('/', [HomeSettingsController::class, 'loginUpdate'])->name('update');
            Route::delete('/', [HomeSettingsController::class, 'loginReset'])->name('reset');
        });

        // Categories for Homepage
        Route::get('/home-settings/categories', [HomeSettingsController::class, 'categories'])->name('home-settings.categories');
        Route::put('/home-settings/categories', [HomeSettingsController::class, 'categoriesUpdate'])->name('home-settings.categories.update');

        // Brands for Homepage
        Route::get('/home-settings/brands', [HomeSettingsController::class, 'brands'])->name('home-settings.brands');
        Route::put('/home-settings/brands', [HomeSettingsController::class, 'brandsUpdate'])->name('home-settings.brands.update');

        // Products for Homepage
        Route::get('/home-settings/products', [HomeSettingsController::class, 'products'])->name('home-settings.products');
        Route::put('/home-settings/products', [HomeSettingsController::class, 'productsUpdate'])->name('home-settings.products.update');

        // Contact Routes
        Route::get('/contacts', [ContactController::class, 'index'])->name('contacts');
        Route::delete('/contact/{id}/delete', [ContactController::class, 'destroy'])->name('contact.delete');
        Route::get('/search', [AdminController::class, 'search'])->name('search');
    });
});
