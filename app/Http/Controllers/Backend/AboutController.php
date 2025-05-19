<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AboutController extends Controller
{
    public function AddAbout()
    {
        return view('Backend.about.add_about');
    }

    public function AllAbout()
    {
        return view('Backend.about.all_about');
    }
}
