<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Frontend\FrontendViewController;
use App\Http\Controllers\Backend\ViewPageController;
use App\Http\Controllers\Backend\AdminController;
use App\Http\Controllers\Backend\SliderController;
use App\Http\Controllers\Backend\OfficeAddressController;
use App\Http\Controllers\Backend\ProductController;
use App\Http\Controllers\Backend\ServiceController;
use App\Http\Controllers\Backend\ClientController;
use App\Http\Controllers\Backend\AboutController;
use App\Http\Controllers\Backend\OurAdvantagesController;
use App\Http\Controllers\Backend\LECSLController;
use App\Http\Controllers\Backend\MissionVisionController;
use App\Http\Controllers\Backend\ChooseSetupController;
use App\Http\Controllers\Backend\ContactUsController;
use App\Http\Controllers\Backend\SocialMediaController;
use App\Http\Controllers\Backend\SettingsController;


// Route for seo

Route::get('clean_room.html', function() {
    return redirect()->route('product.details', ['id' => 10]);
});
Route::get('ammonia_cold.html', function() {
    return redirect()->route('product.details', ['id' => 2]);
});
Route::get('round_cool_tower.html', function() {
    return redirect()->route('product.details', ['id' => 8]);
});
Route::get('freon_cold.html', function() {
    return redirect()->route('product.details', ['id' => 7]);
});
Route::get('about_page.html', function() {
    return redirect()->route('about.us');
});

Route::get('contact_page.html', function() {
    return redirect()->route('contact.us');
});

Route::get('auh_hvac.html', function() {
   return redirect()->route('contact.us');
});

Route::get('air_scroll_chiller.html', function() {
       return redirect()->route('product.details', ['id' => 6]);
});
Route::get('air_screw_chiller.html', function() {
    return redirect()->route('product.details', ['id' => 5]);
});
Route::get('services_page.html', function() {
     return redirect()->route('about.us');
});
Route::get('index.html', function() {
     return redirect()->route('home.index');
});




Route::get('/',[FrontendViewController::class,'Home'])->name('home.index');
Route::get('about/us',[FrontendViewController::class,'AboutUs'])->name('about.us');
Route::get('product',[FrontendViewController::class,'Product'])->name('product');
Route::get('contact/us',[FrontendViewController::class,'ContactUs'])->name('contact.us');
Route::get('photo-gallery',[FrontendViewController::class,'PhotoGallery'])->name('photo.gallery');
Route::get('product/details/{id}',[FrontendViewController::class,'ProductDetails'])->name('product.details');


    //Slider Controller
    Route::controller(SliderController::class)->group(function () {
        Route::get('add/slider', 'AddSlider')->name('add.slider');
        Route::post('slider/store', 'SliderStore')->name('store.slider');
        Route::get('all/slider', 'AllUSlider')->name('all.slider');
        Route::get('edit/slider/{id}', 'EditSlider')->name('edit.slider');
        Route::post('update/slider', 'UpdateSlider')->name('update.slider');
        Route::get('delete/slider/{id}', 'DeleteSlider')->name('delete.slider');
    });
    //Office Address Controller
    Route::controller(OfficeAddressController::class)->group(function () {
        Route::get('add/office/address', 'AddOfficeAddress')->name('add.office.address');
        Route::post('store/office/address', 'StoreOfficeAddress')->name('store.office.address');
        Route::get('all/office/address', 'AllOfficeAddress')->name('all.office.address');
        Route::get('edit/office/address/{id}', 'EditOfficeAddress')->name('edit.office.address');
        Route::post('update/office/address', 'UpdateOfficeAddress')->name('update.office.address');
        Route::get('delete/office/address/{id}', 'DeleteOfficeAddress')->name('delete.office.address');
    });
    //product Controller
    Route::controller(ProductController::class)->group(function () {
        Route::get('add/product', 'AddProduct')->name('add.product');
        Route::post('store/product', 'StoreProduct')->name('store.product');
        Route::get('all/product', 'AllProduct')->name('all.product');
        Route::get('edit/product/{id}', 'EditProduct')->name('edit.product');
        Route::post('update/product/', 'UpdateProduct')->name('update.product');
        Route::get('delete/product/{id}', 'DeleteProduct')->name('delete.product');
    });
    //Client Controller
    Route::controller(ClientController::class)->group(function () {
        Route::get('add/client', 'AddClient')->name('add.client');
        Route::post('store/client', 'StoreClient')->name('store.client');
        Route::get('all/client', 'AllClient')->name('all.client');
        Route::get('edit/client', 'EditClient')->name('edit.client');
        Route::get('delete/client/{id}', 'DeleteClient')->name('delete.client');
    });
    //About Controller
    Route::controller(AboutController::class)->group(function () {
        Route::get('add/about', 'AddAbout')->name('add.about');
        Route::post('store/about', 'StoreAbout')->name('store.about');
        Route::get('all/about', 'AllAbout')->name('all.about');
        Route::get('edit/about/{id}', 'EditAbout')->name('edit.about');

        Route::post('update/meta', 'UpdateAboutMeta')->name('update.about.meta');
        Route::post('update/about', 'UpdateAbout')->name('update.about');
    });

    //ContactUs Controller
    Route::controller(ContactUsController::class)->group(function () {
        Route::get('add/contact/us', 'AddContactUs')->name('add.contact.us');
        Route::post('store/contact/us', 'StoreContactUs')->name('store.contact.us');
        Route::post('update/meta', 'UpdateContactMeta')->name('update.contact.meta');
        Route::post('update/contact/us', 'UpdateContactUs')->name('update.contact.us');

        Route::post('store/contact/info', 'StoreContactInfo')->name('store.contact.info');
        Route::get('all/contact/info', 'AllContactInfo')->name('all.contact.info');
        Route::get('delete/contact/info/{id}', 'DeleteContactInfo')->name('delete.contact.info');
        Route::get('all/contact/us', 'AllContactUs')->name('all.contact.us');
        Route::get('edit/contact/us', 'EditContactUs')->name('edit.contact.us');
        Route::get('update/contact/us', 'UpdateContactUs')->name('update.contact.us');
        Route::get('delete/contact/us', 'DeleteContactUs')->name('delete.contact.us');
    });
    //Social Media Controller
    Route::controller(SocialMediaController::class)->group(function () {
        Route::get('add/social/media', 'AddSocialMedia')->name('add.social.media');
        Route::get('all/social/media', 'AllSocialMedia')->name('all.social.media');
        Route::post('update/social/media', 'UpdateSocialMedia')->name('update.social.media');

    });
    //Settings Controller
    Route::controller(SettingsController::class)->group(function () {
        Route::get('update/settings', 'UpdateSettings')->name('update.settings');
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
