<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\PricingController;
use App\Http\Controllers\Admin\BlogController as AdminBlogController;
use App\Models\Blog;
use App\Http\Controllers\SitemapController;
use App\Http\Controllers\RobotsController;

Route::get('/sitemap.xml', [SitemapController::class, 'index']);
Route::get('/robots.txt', [RobotsController::class, 'index']);




// 🔹 Basic Pages
// Home page ('/') is defined further down so it can load the latest blogs.
Route::view('/about', 'about');
Route::view('/privacy', 'privacy');
Route::view('/technology', 'technology');
Route::view('/events', 'events');
Route::get('/pricing', [PricingController::class, 'index'])->name('pricing');

// 🔹 Services
Route::prefix('services')->group(function () {
    Route::get('/it-consult', [ServiceController::class, 'itConsult']);
    Route::get('/full-stack-dev', [ServiceController::class, 'fullStackDev']);
    Route::get('/backend-dev', [ServiceController::class, 'backendDev']);
    Route::get('/web-dev', [ServiceController::class, 'webDev']);
    Route::get('/web-design', [ServiceController::class, 'webDesign']);
    Route::get('/worepress', [ServiceController::class, 'worepress']);
    Route::get('/seo', [ServiceController::class, 'seo']);
    Route::get('/digital-market', [ServiceController::class, 'digitalMarket']);
    Route::get('/video-edit', [ServiceController::class, 'videoEdit']);
    Route::get('/logo-design', [ServiceController::class, 'logoDesign']);
    Route::get('/software-dev', [ServiceController::class, 'softwareDev']);
    Route::get('/ai-software-dev', [ServiceController::class, 'aiSoftwareDev']);
});

// 🔹 Contact (Frontend)
Route::view('/contact', 'contact');
Route::post('/contact/store', [ContactController::class, 'store'])->name('contact.store');

// 🔹 Admin Login Routes
Route::get('/admin/login', [AdminController::class, 'showLogin'])->name('admin.login');
Route::post('/admin/login', [AdminController::class, 'login'])->name('admin.login.submit');
Route::get('/admin/logout', [AdminController::class, 'logout'])->name('admin.logout');

// 🔹 Admin Protected Routes
Route::prefix('admin')->middleware('auth')->group(function () {
    // Dashboard
    Route::view('/', 'admin.dashboard')->name('admin.home'); 
    Route::view('/dashboard', 'admin.dashboard')->name('admin.dashboard');

    // Contacts CRUD
    Route::get('/contacts', [ContactController::class, 'index'])->name('admin.contacts.index');
    Route::get('/contacts/{id}', [ContactController::class, 'show'])->name('admin.contacts.show');
    Route::delete('/contacts/{id}', [ContactController::class, 'destroy'])->name('admin.contacts.destroy');

    // Appointments CRUD
    Route::get('/appointments', [AppointmentController::class, 'index'])->name('admin.appointments.index');
    Route::get('/appointments/{id}', [AppointmentController::class, 'show'])->name('admin.appointments.show');
    Route::delete('/appointments/{id}', [AppointmentController::class, 'destroy'])->name('admin.appointments.destroy');

    // Future routes
    Route::view('/services', 'admin.services.index')->name('admin.services.index');
    Route::view('/settings', 'admin.settings')->name('admin.settings');
});

// 🔹 Appointment Booking (Public)
Route::post('/appointment/store', [AppointmentController::class, 'store'])->name('appointment.store');

// For Blogs
Route::get('/blogs', [BlogController::class, 'index'])->name('blogs.index');
Route::get('/blogs/{slug}', [BlogController::class, 'show'])->name('blogs.show');
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    Route::post('blogs/upload-image', [AdminBlogController::class, 'uploadImage'])->name('blogs.upload-image');
    Route::resource('blogs', AdminBlogController::class)->except('show');
});

// Home route to show latest 3 blogs
Route::get('/', function () {
    $blogs = Blog::latest()->take(3)->get(); // latest 3 blogs
    return view('home', compact('blogs'));
});




