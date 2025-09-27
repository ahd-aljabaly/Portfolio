<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\WebsiteController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\SkillController;
use App\Http\Controllers\Admin\ResumeController;
use App\Http\Controllers\Admin\ProjectController;
use App\Http\Controllers\Admin\ServiceController;
use App\Http\Controllers\Admin\TestimonialController;

// Route::get('/', function () {
//     return view('index');
// });

Route::get('/', [WebsiteController::class, 'index'])->name('website.index');
Route::post('/', [WebSiteController::class , 'contact_save']);

Route::get('/project/{project:slug}', [WebsiteController::class, 'show_project'])->name('project.details');



Route::get('/project-details', function () {
    return view('project-details');
});

Route::get('/service-details', function () {
    return view('service-details');
})->name('service-details');

Route::get('/starter-page', function () {
    return view('starter-page');
});

Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminController::class , 'index'])->name('index');
    Route::get('/settings', [AdminController::class , 'settings'])->name('settings');
    Route::put('/settings', [AdminController::class , 'settings_save']);
    Route::get('/about', [AdminController::class , 'about'])->name('about');
    Route::put('/about', [AdminController::class , 'about_save']);
    Route::resource('skills', SkillController::class);
    Route::resource('resume', ResumeController::class);
    Route::resource('service', ServiceController::class);
    Route::resource('testimonial', TestimonialController::class);
    Route::resource('projects', ProjectController::class);

     Route::get('/contact-messages', [AdminController::class, 'contact_messages'])->name('contact_messages');
    Route::get('/contact-messages/{id}', [AdminController::class, 'contact_messages_show'])->name('contact_messages.show');
    Route::post('/contact-messages/{id}', [AdminController::class, 'contact_messages_reply'])->name('contact_messages.reply');
    Route::delete('/contact-messages/{id}', [AdminController::class, 'contact_messages_destroy'])->name('contact_messages.destroy');
});

