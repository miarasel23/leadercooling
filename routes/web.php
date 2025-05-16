<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Frontend\FrontendViewController;
use App\Http\Controllers\Backend\ViewPageController;
use App\Http\Controllers\Backend\AdminController;

// Route::get('/', function () {
//     return view('welcome');
// });

Route::get('/',[FrontendViewController::class,'Home'])->name('home.index');
Route::get('about/us',[FrontendViewController::class,'AboutUs'])->name('about.us');
Route::get('product',[FrontendViewController::class,'Product'])->name('product');
Route::get('contact/us',[FrontendViewController::class,'ContactUs'])->name('contact.us');
Route::get('product/details',[FrontendViewController::class,'ProductDetails'])->name('product.details');


    //View Page Controller
    Route::controller(ViewPageController::class)->group(function () {
        Route::get('all/certificate/register', 'AllCertificateRegister')->name('all.certificate.register');
        Route::get('all/user/certificate', 'AllUserCertificate')->name('all.user.certificate');
        Route::get('download/certificate', 'DownloadCertificate')->name('download.certificate');
        Route::get('all/certificate/name', 'AllCertificateName')->name('all.certificate.name');
        Route::get('view/certificate', 'ViewCertificate')->name('view.certificate');
    });

    //Admin
Route::middleware(['auth'])->group(function () {
    Route::get('/admin/dashboard', [AdminController::class, 'AdminDashboard'])->name('admin.dashboard');
    Route::get('/admin/logout', [AdminController::class, 'AdminDestroy'])->name('admin.logout');
    Route::get('/admin/profile', [AdminController::class, 'AdminProfile'])->name('admin.profile');
    Route::post('/admin/profile/store', [AdminController::class, 'AdminProfileStore'])->name('admin.profile.store');
    Route::get('/admin/change/password', [AdminController::class, 'AdminChangePassword'])->name('admin.change.password');
    Route::post('/update/password', [AdminController::class, 'updatePassword'])->name('update.password');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';