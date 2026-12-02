<?php
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\ProgramController;
use App\Http\Controllers\Applicant\ApplicationController;
use App\Http\Controllers\Applicant\DashboardController as ApplicantDashboardController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\DocumentController;
use App\Http\Controllers\HomeController;
use App\Http\Middleware\CheckAdmissionPeriod;
use Illuminate\Support\Facades\Route;

// Route::middleware('guest')->group(function () {
//     Route::get('/register', [RegisterController::class, 'create'])->name('register');
//     Route::post('/register', [RegisterController::class, 'store'])->name('register.store');
//     Route::get('/login', [LoginController::class, 'create'])->name('login');
//     Route::post('/login', [LoginController::class, 'store'])->name('login.store')
//         ->middleware('throttle:5,1');
// });

// Route::post('/logout', [LoginController::class, 'destroy'])->name('logout')->middleware('auth');

// Route::middleware('auth')->prefix('applicant')->name('applicant.')->group(function () {
//     Route::get('/dashboard', ApplicantDashboardController::class)->name('dashboard');
// });

// Route::get('/', [HomeController::class, 'index'])->name('home');

// Route::get('/apply', [HomeController::class, 'apply'])->name('apply')->middleware(CheckAdmissionPeriod::class);

// Route::get('/sampleform', [HomeController::class, 'sampleform'])->name('sampleform');

// Route::post('/sample/request', [HomeController::class, 'request'])->name('sample');

// ------------------ Public pages ------------------
Route::get('/', [HomeController::class, 'index'])->name('home');

// the "Apply Now" button on the home page
Route::redirect('/apply', '/applicant/application/create')->name('apply');

// ------------------ Guest only ------------------
Route::middleware('guest')->group(function () {
    Route::get('/register', [RegisterController::class, 'create'])->name('register');
    Route::post('/register', [RegisterController::class, 'store'])->name('register.store');
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store'])->name('login.store')
        ->middleware('throttle:5,1'); // max 5 login attempts per minute
});

// ------------------ Any logged-in user ------------------
Route::middleware('auth')->group(function () {
    Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');
});

// ------------------ Applicant area ------------------
Route::middleware(['auth', 'role:applicant'])->prefix('applicant')->name('applicant.')->group
(function () {
    Route::get('/dashboard', ApplicantDashboardController::class)->name('dashboard');
     //Route::resource('applications', ApplicantController::class); //
    //Route::resource('documents', DocumentController::class); // App\Http\Controllers\DocumentController
});

// ------------------ Admin area ------------------
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', AdminDashboardController::class)->name('dashboard');
    Route::resource('programs', ProgramController::class);
});
