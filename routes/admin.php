<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\LoginController;
use App\Http\Controllers\Admin\SliderController;
use App\Http\Controllers\Admin\NoticeController;
use App\Http\Controllers\Admin\EventController;
use App\Http\Controllers\Admin\MediaCoverageController;
use App\Http\Controllers\Admin\AlumniController;
use App\Http\Controllers\Admin\GalleryController;
use App\Http\Controllers\Admin\PublicationController;
use App\Http\Controllers\Admin\AchieverController;
use App\Http\Controllers\FeedbackController;
use App\Http\Controllers\Admin\CareerOpeningController;
use App\Http\Controllers\AdmissionRegistrationController;


Route::get('/', function () {
        return view('admin.login.signin'); // Loads resources/views/admin/dashboard.blade.php
    })->name('login');
    
Route::post('/login', [LoginController::class, 'login'])->name('login.submit');
Route::get('/logout', [LoginController::class, 'logout'])->name('logout');

Route::middleware(['admin.auth'])->group(function () {

    // Dashboard: totals and latest entries from the Enquiry, Feedback and Career forms
    Route::get('/dashboard', function () {
        $week = now()->subDays(7);
        $count = fn ($model) => ['total' => $model::count(), 'week' => $model::where('created_at', '>=', $week)->count()];

        return view('admin.dashboard', [
            'stats' => [
                'enquiries' => $count(\App\Models\Enenquirie::class),
                'feedback'  => $count(\App\Models\Feedback::class),
                'careers'   => $count(\App\Models\Career::class),
            ],
            'openJobs'   => \App\Models\CareerOpening::where('is_active', true)->count(),
            'mediaCount' => \App\Models\MediaCoverage::count(),
            'latestMedia' => \App\Models\MediaCoverage::latest('id')->take(4)->get(),
            'enquiries'  => \App\Models\Enenquirie::latest()->take(5)->get(),
            'feedbacks'  => \App\Models\Feedback::latest()->take(5)->get(),
            'careers'    => \App\Models\Career::latest()->take(5)->get(),
            'ratings'    => \App\Models\Feedback::selectRaw('satisfaction, count(*) as n')->groupBy('satisfaction')->pluck('n', 'satisfaction'),
        ]);
    })->name('dashboard');
    Route::get('/user/password', [LoginController::class, 'showChangeForm'])->name('password.change');
        // Handle change-password POST
    Route::post('/user/password', [LoginController::class, 'update'])->name('password.update');
    Route::get('feedback', [FeedbackController::class, 'index'])->name('feedback.index');
    Route::delete('feedback/{id}', [FeedbackController::class, 'destroy'])->name('feedback.destroy');
    Route::resource('registrations', AdmissionRegistrationController::class)->only(['index', 'show', 'update', 'destroy']); // Online Registration form entries
    Route::resource('career-openings', CareerOpeningController::class)->except(['show']); // job cards on /careers
    Route::resource('slider', SliderController::class);
    Route::resource('notice', NoticeController::class);
    Route::resource('event', EventController::class);
    Route::resource('media-coverage', MediaCoverageController::class)->parameters(['media-coverage' => 'media'])->except(['show']); // newspaper clippings on the homepage
    Route::resource('alumni', AlumniController::class);
    Route::delete('gallery/{gallery}/image/{index}', [GalleryController::class, 'deleteImage'])
        ->name('gallery.image.delete');
    // Resource routes for CRUD    
    Route::resource('gallery', GalleryController::class);
    // Route::resource('get-publication', PublicationController::class);
    Route::resource('get-publication', PublicationController::class)
        ->parameters(['get-publication' => 'publication'])
        ->names('get-publication');
    Route::resource('achievers', AchieverController::class)->except(['show']);

    // Optional shortcuts to create specific type directly
    Route::get('achievers/create/academic', [AchieverController::class, 'create'])
        ->name('achievers.create.academic')
        ->defaults('type', 'academic');

    Route::get('achievers/create/star', [AchieverController::class, 'create'])
        ->name('achievers.create.star')
        ->defaults('type', 'star');

    // Optional filtered index routes
    Route::get('achievers/academic', [AchieverController::class, 'index'])
        ->name('achievers.index.academic')
        ->defaults('type', 'academic');

    Route::get('achievers/star', [AchieverController::class, 'index'])
        ->name('achievers.index.star')
        ->defaults('type', 'star');
});

