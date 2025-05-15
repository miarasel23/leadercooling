<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Frontend\FrontendViewController;

// Route::get('/', function () {

//     return view('Frontend.index');
// });
Route::get('/',[FrontendViewController::class,'Home'])->name('home.index');
Route::get('about/us',[FrontendViewController::class,'AboutUs'])->name('about.us');
Route::get('product',[FrontendViewController::class,'Product'])->name('product');
Route::get('contact/us',[FrontendViewController::class,'ContactUs'])->name('contact.us');
Route::get('product/details',[FrontendViewController::class,'ProductDetails'])->name('product.details');