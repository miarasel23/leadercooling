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


Route::get('/',[FrontendViewController::class,'Home'])->name('home.index');
Route::get('about/us',[FrontendViewController::class,'AboutUs'])->name('about.us');
Route::get('product',[FrontendViewController::class,'Product'])->name('product');
Route::get('contact/us',[FrontendViewController::class,'ContactUs'])->name('contact.us');
Route::get('product/details',[FrontendViewController::class,'ProductDetails'])->name('product.details');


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
        Route::get('all/product', 'AllProduct')->name('all.product');
        Route::get('edit/product', 'EditProduct')->name('edit.product');
        Route::get('delete/product', 'DeleteProduct')->name('delete.product');
    });
    //Service Controller
    Route::controller(ServiceController::class)->group(function () {
        Route::get('add/service', 'AddService')->name('add.service');
        Route::get('all/service', 'AllService')->name('all.service');
        Route::get('edit/service', 'EditService')->name('edit.service');
        Route::get('delete/service', 'DeleteService')->name('delete.service');

        Route::get('add/offer', 'AddOffer')->name('add.offer');
        Route::get('all/offer', 'AllOffer')->name('all.offer');
    });
    //Client Controller
    Route::controller(ClientController::class)->group(function () {
        Route::get('add/client', 'AddClient')->name('add.client');
        Route::post('store/client', 'StoreClient')->name('store.client');
        Route::get('all/client', 'AllClient')->name('all.client');
        Route::get('edit/client', 'EditClient')->name('edit.client');
        Route::get('delete/client', 'DeleteClient')->name('delete.client');
    });
    //About Controller
    Route::controller(AboutController::class)->group(function () {
        Route::get('add/about', 'AddAbout')->name('add.about');
        Route::post('store/about', 'StoreAbout')->name('store.about');
        Route::get('all/about', 'AllAbout')->name('all.about');
        Route::get('edit/about', 'EditAbout')->name('edit.about');
        Route::get('delete/about', 'DeleteAbout')->name('delete.about');
    });
    //Our Advantages Controller
    Route::controller(OurAdvantagesController::class)->group(function () {
        Route::get('add/our/advantages', 'AddOurAdvantages')->name('add.our.advantages');
        Route::post('store/our/advantages', 'StoreOurAdvantages')->name('store.our.advantages');
        Route::get('all/our/advantages', 'AllOurAdvantages')->name('all.our.advantages');
        Route::get('edit/our/advantages', 'EditOurAdvantages')->name('edit.our.advantages');
        Route::get('delete/our/advantages', 'DeleteOurAdvantages')->name('delete.our.advantages');
    });
    //LECSL Controller
    Route::controller(LECSLController::class)->group(function () {
        Route::get('add/lecsl', 'AddLECSL')->name('add.lecsl');
        Route::get('all/lecsl', 'AllLECSL')->name('all.lecsl');
        Route::get('edit/lecsl', 'EditLECSL')->name('edit.lecsl');
        Route::get('update/lecsl', 'UpdateLECSL')->name('update.lecsl');
        Route::get('delete/lecsl', 'DeleteLECSL')->name('delete.lecsl');
    });
    //mission.vision Controller
    Route::controller(MissionVisionController::class)->group(function () {
        Route::get('add/mission/vision', 'AddMissionVision')->name('add.mission.vision');
        Route::get('all/mission/vision', 'AllMissionVision')->name('all.mission.vision');
        Route::get('edit/mission/vision', 'EditMissionVision')->name('edit.mission.vision');
        Route::get('update/mission/vision', 'UpdateMissionVision')->name('update.mission.vision');
        Route::get('delete/mission/vision', 'DeleteMissionVision')->name('delete.mission.vision');
    });
    //Choose Setup Controller
    Route::controller(ChooseSetupController::class)->group(function () {
        Route::get('add/category', 'AddCategory')->name('add.category');
        Route::get('add/choose/setup', 'AddChooseSetup')->name('add.choose.setup');
        Route::get('all/choose/setup', 'AllChooseSetup')->name('all.choose.setup');
        Route::get('all/category', 'AllCategory')->name('all.category');
        Route::get('edit/choose/setup', 'EditChooseSetup')->name('edit.choose.setup');
        Route::get('update/choose/setup', 'UpdateChooseSetup')->name('update.choose.setup');
        Route::get('delete/choose/setup', 'DeleteChooseSetup')->name('delete.choose.setup');
    });
    //ContactUs Controller
    Route::controller(ContactUsController::class)->group(function () {
        Route::get('add/contact/us', 'AddContactUs')->name('add.contact.us');
        Route::post('store/contact/us', 'StoreContactUs')->name('store.contact.us');
        Route::post('store/contact/info', 'StoreContactInfo')->name('store.contact.info');
        Route::get('all/contact/info', 'AllContactInfo')->name('all.contact.info');
        Route::get('all/contact/us', 'AllContactUs')->name('all.contact.us');
        Route::get('edit/contact/us', 'EditContactUs')->name('edit.contact.us');
        Route::get('update/contact/us', 'UpdateContactUs')->name('update.contact.us');
        Route::get('delete/contact/us', 'DeleteContactUs')->name('delete.contact.us');
    });
    //Social Media Controller
    Route::controller(SocialMediaController::class)->group(function () {
        Route::get('add/social/media', 'AddSocialMedia')->name('add.social.media');
        Route::get('all/social/media', 'AllSocialMedia')->name('all.social.media');
        Route::get('edit/social/media', 'EditSocialMedia')->name('edit.social.media');
        Route::get('update/social/media', 'UpdateSocialMedia')->name('update.social.media');
        Route::get('delete/social/media', 'DeleteSocialMedia')->name('delete.social.media');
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