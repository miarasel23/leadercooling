<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class SliderController extends Controller
{
    public function AddSlider()
    {
        return view('Backend.slider.slider_add');
    }

    public function AllUSlider()
    {
        return view('Backend.slider.all_slider');
    }
}