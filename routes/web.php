<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ClinicRegisterController;
use App\Http\Controllers\Step1Controller;
use App\Http\Controllers\Step2Controller;
use App\Http\Controllers\ClinicAppointmentController;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\ClinicFieldController;
use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\ClinicHomeController;
use App\Http\Controllers\Clinic\SettingsController; 
use App\Http\Controllers\User\PetController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

// Public route
Route::get('/', function () {
    return view('/auth/login');
});

// User dashboard (accessible to all authenticated users)
Route::get('/dashboard', function () {
    return view('/user/dashboard');
})->middleware(['auth'])->name('dashboard');

// ========== ADMIN ROUTES ==========
Route::middleware(['auth', 'role:admin'])->group(function () {
    // Admin dashboard
    Route::get('/admin/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
    
    // User management
    Route::get('/admin/usermag', [AdminController::class, 'usermag'])->name('admin.usermag');
    Route::get('/admin/user-stats/{type}', [AdminController::class, 'getUserStats']);
    Route::delete('/admin/users/{id}', [AdminController::class, 'deleteUser'])->name('admin.users.delete');
    Route::get('/admin/users/{id}/edit', [AdminController::class, 'editUser'])->name('admin.users.edit');
    Route::put('/admin/users/{id}', [AdminController::class, 'updateUser'])->name('admin.users.update');
    
    // Admin settings
    Route::get('/admin/settings', [AdminController::class, 'settings'])->name('admin.settings');
    Route::post('/admin/settings', [AdminController::class, 'updateSettings'])->name('admin.updateSettings');
    
    // Clinic list and detail management
    Route::get('/admin/clinics', [AdminController::class, 'clinicList'])->name('admin.clinics');
    Route::get('/admin/clinics/{id}', [AdminController::class, 'viewClinic'])->name('admin.clinics.view');
    Route::put('/clinics/{id}/update-details', [AdminController::class, 'updateClinicDetails'])->name('admin.clinic.updateDetails');
    Route::put('/clinics/{userId}/update-account', [AdminController::class, 'updateClinicAccount'])->name('admin.clinic.updateAccount');
    Route::get('/admin/clinic/{id}/download', [AdminController::class, 'downloadClinicInfo'])->name('admin.clinic.download');
    
    // Clinic registration routes
    Route::get('/clinic/step1', [Step1Controller::class, 'create'])->name('step1.create');
    Route::post('/clinic/step1', [Step1Controller::class, 'store'])->name('step1.store');
    Route::get('/clinic/step2', [Step2Controller::class, 'create'])->name('step2.create');
    Route::post('/clinic/step2', [Step2Controller::class, 'store'])->name('step2.store');
    Route::get('/clinic/register', [ClinicRegisterController::class, 'showRegisterForm'])->name('clinic.showForm');
    Route::post('/clinic/register', [ClinicRegisterController::class, 'register'])->name('clinic.register');
});

// ========== CLINIC ROUTES ==========
Route::middleware(['auth', 'role:clinic'])->group(function () {
    // Clinic dashboard
    Route::get('/clinic/dashboard', function () {
        return view('clinic.dashboard');
    })->name('clinic.dashboard');
    
    // Gallery management
    Route::get('/clinic/gallery', [GalleryController::class, 'index'])->name('clinic.gallery.index');
    Route::post('/clinic/gallery', [GalleryController::class, 'store'])->name('clinic.gallery.store');
    Route::delete('/clinic/gallery/{id}', [GalleryController::class, 'destroy'])->name('clinic.gallery.delete');
    
    // Field management
    Route::get('/clinic/fields', [ClinicFieldController::class, 'index'])->name('clinic.fields.index');
    Route::post('/clinic/fields', [ClinicFieldController::class, 'store'])->name('clinic.fields.store');
    Route::get('/clinic/fields/{id}/edit', [ClinicFieldController::class, 'edit'])->name('clinic.fields.edit');
    Route::put('/clinic/fields/{id}', [ClinicFieldController::class, 'update'])->name('clinic.fields.update');
    Route::delete('/clinic/fields/{id}', [ClinicFieldController::class, 'destroy'])->name('clinic.fields.destroy');
    
    // Homepage customization
    Route::prefix('clinic')->name('clinic.')->group(function () {
        Route::get('/home', [ClinicHomeController::class, 'index'])->name('home');
        Route::post('/home', [ClinicHomeController::class, 'updateContent'])->name('home.update');
        Route::post('/services', [ClinicHomeController::class, 'storeService'])->name('services.store');
        Route::put('/services/{service}', [ClinicHomeController::class, 'updateService'])->name('services.update');
        Route::delete('/services/{service}', [ClinicHomeController::class, 'destroyService'])->name('services.destroy');
        
        // Settings
        Route::get('/settings', [SettingsController::class, 'index'])->name('settings.index');
        Route::put('/settings/profile', [SettingsController::class, 'updateProfile'])->name('settings.update-profile');
        Route::put('/settings/password', [SettingsController::class, 'updatePassword'])->name('settings.update-password');
        
        // Status update
        Route::post('/update-status', [\App\Http\Controllers\Clinic\StatusController::class, 'updateStatus'])->name('update.status');
        
        // Appointments management
        Route::get('/appointments', [\App\Http\Controllers\Clinic\AppointmentController::class, 'index'])->name('appointments.index');
        Route::get('/appointments/{id}', [\App\Http\Controllers\Clinic\AppointmentController::class, 'show'])->name('appointments.show');
        Route::put('/appointments/{id}/status', [\App\Http\Controllers\Clinic\AppointmentController::class, 'updateStatus'])->name('appointments.update-status');
    });
});

// ========== PUBLIC APPOINTMENT ROUTES ==========
Route::middleware(['auth'])->group(function () {
    Route::post('/appointments/{clinic}', [AppointmentController::class, 'store'])->name('appointments.store');
    Route::get('/appointments/{id}', [AppointmentController::class, 'show'])->name('appointments.show');
    Route::get('clinic/appointments/preview/{clinic}', [AppointmentController::class, 'previewForm'])->name('appointments.preview');
});

require __DIR__.'/auth.php';
