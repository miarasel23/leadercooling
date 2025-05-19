<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    public function AddService()
    {
        return view('Backend.serviceOffer.add_service');
    }

    public function AllService()
    {
        return view("Backend.serviceOffer.all_service");
    }

    public function AddOffer()
    {
        return view('Backend.serviceOffer.add_offer');
    }

    public function AllOffer()
    {
        return view('Backend.serviceOffer.all_offer');
    }
}
