<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\ContentController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\EventController;
use App\Http\Controllers\Admin\GalleryController;
use App\Http\Controllers\Admin\InquiryController;
use App\Http\Controllers\Admin\PackageController;
use App\Http\Controllers\Admin\ServiceController;
use App\Http\Controllers\Admin\StaffController;
use App\Http\Controllers\Admin\TestimonialController;
use App\Http\Controllers\Admin\VideoController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;

// Public Website Routes
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/about', [PageController::class, 'about'])->name('about');
Route::get('/services', [PageController::class, 'services'])->name('services.index');
Route::get('/services/{slug}', [PageController::class, 'serviceShow'])->name('services.show');
Route::get('/events', [PageController::class, 'events'])->name('events.index');
Route::get('/events/{slug}', [PageController::class, 'eventShow'])->name('events.show');
Route::get('/gallery', [PageController::class, 'gallery'])->name('gallery');
Route::get('/videos', [PageController::class, 'videos'])->name('videos');
Route::get('/testimonials', [PageController::class, 'testimonials'])->name('testimonials');
Route::post('/testimonials', [PageController::class, 'submitTestimonial'])->name('testimonials.submit');
Route::get('/packages', [PageController::class, 'packages'])->name('packages');
Route::get('/contact', [PageController::class, 'contact'])->name('contact');
Route::post('/contact', [PageController::class, 'contactSubmit'])->name('contact.submit');

// SEO Sitemap
Route::get('/sitemap.xml', function () {
    $urls = [
        route('home'),
        route('about'),
        route('services.index'),
        route('events.index'),
        route('gallery'),
        route('videos'),
        route('testimonials'),
        route('packages'),
        route('contact'),
    ];

    return response()
        ->view('sitemap', ['urls' => $urls])
        ->header('Content-Type', 'application/xml');
})->name('sitemap');

// Admin Authentication Routes
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');

    // Protected Admin Dashboard Routes
    Route::middleware(['auth', 'admin'])->group(function () {
        Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
        Route::get('/analytics', [DashboardController::class, 'analytics'])->name('analytics');
        Route::post('/notifications/read', [DashboardController::class, 'markNotificationsRead'])->name('notifications.read');

        // Inquiries & CSV Export
        Route::get('/inquiries', [InquiryController::class, 'index'])->name('inquiries.index');
        Route::get('/inquiries/export', [InquiryController::class, 'exportCsv'])->name('inquiries.export');
        Route::patch('/inquiries/{inquiry}/status', [InquiryController::class, 'updateStatus'])->name('inquiries.status');
        Route::post('/inquiries/{inquiry}/confirm-email', [InquiryController::class, 'confirmEmail'])->name('inquiries.confirm-email');
        Route::post('/inquiries/{inquiry}/confirm-whatsapp', [InquiryController::class, 'confirmWhatsapp'])->name('inquiries.confirm-whatsapp');
        Route::delete('/inquiries/{inquiry}', [InquiryController::class, 'destroy'])->name('inquiries.destroy');

        // Services & Packages
        Route::resource('/services', ServiceController::class)->except(['show']);
        Route::resource('/packages', PackageController::class)->except(['show']);

        // Homepage Banners & Promotional Content
        Route::get('/content', [ContentController::class, 'edit'])->name('content.edit');
        Route::put('/content', [ContentController::class, 'update'])->name('content.update');

        // Staff Accounts (Admin Role Only)
        Route::get('/staff', [StaffController::class, 'index'])->name('staff.index');
        Route::post('/staff', [StaffController::class, 'store'])->name('staff.store');
        Route::patch('/staff/{user}/role', [StaffController::class, 'updateRole'])->name('staff.role');
        Route::delete('/staff/{user}', [StaffController::class, 'destroy'])->name('staff.destroy');

        // Events / Concepts
        Route::resource('/events', EventController::class)->except(['show']);

        // Photo Gallery
        Route::get('/gallery', [GalleryController::class, 'index'])->name('gallery.index');
        Route::post('/gallery', [GalleryController::class, 'store'])->name('gallery.store');
        Route::patch('/gallery/{galleryItem}/toggle', [GalleryController::class, 'toggle'])->name('gallery.toggle');
        Route::delete('/gallery/{galleryItem}', [GalleryController::class, 'destroy'])->name('gallery.destroy');

        // Video Gallery
        Route::get('/videos', [VideoController::class, 'index'])->name('videos.index');
        Route::post('/videos', [VideoController::class, 'store'])->name('videos.store');
        Route::put('/videos/{video}', [VideoController::class, 'update'])->name('videos.update');
        Route::patch('/videos/{video}/toggle', [VideoController::class, 'toggle'])->name('videos.toggle');
        Route::delete('/videos/{video}', [VideoController::class, 'destroy'])->name('videos.destroy');

        // Testimonials Moderation
        Route::get('/testimonials', [TestimonialController::class, 'index'])->name('testimonials.index');
        Route::patch('/testimonials/{testimonial}/toggle', [TestimonialController::class, 'toggle'])->name('testimonials.toggle');
        Route::delete('/testimonials/{testimonial}', [TestimonialController::class, 'destroy'])->name('testimonials.destroy');
    });
});
