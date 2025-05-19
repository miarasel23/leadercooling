<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class OurAdvantagesController extends Controller
{
    public function AddOurAdvantages()
    {
        return view('Backend.Oadvantages.add_advantages');
    }

    public function AllOurAdvantages()
    {
        return view('Backend.Oadvantages.all_advandages');
    }
}
