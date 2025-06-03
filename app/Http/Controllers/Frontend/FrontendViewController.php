<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ContactUs;
use App\Models\AboutUs;

class FrontendViewController extends Controller
{
    public function Home()
    {
        return view('Frontend.index');
    }

    public function AboutUs()
    {
        $data = AboutUs::get();
        // dd($data);
        return view('Frontend.Pages.about_us',compact('data'));
    }

    public function Product()
    {
        return view('Frontend.Pages.product');
    }

    public function ContactUs()
    {
        $GetData = ContactUs::get();
        return view('Frontend.Pages.contact_us',compact('GetData'));
    }

    public function ProductDetails()
    {
        return view('Frontend.Pages.product_details');
    }
}
