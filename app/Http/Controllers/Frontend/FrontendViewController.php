<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ContactUs;

class FrontendViewController extends Controller
{
    public function Home()
    {
        return view('Frontend.index');
    }

    public function AboutUs()
    {
        return view('Frontend.Pages.about_us');
    }

    public function Product()
    {
        return view('Frontend.Pages.product');
    }

    public function ContactUs()
    {
        $GetData = ContactUs::get();
        // @dd($GetData);
        return view('Frontend.Pages.contact_us',compact('GetData'));
    }

    public function ProductDetails()
    {
        return view('Frontend.Pages.product_details');
    }
}