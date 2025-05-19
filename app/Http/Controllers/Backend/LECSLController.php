<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class LECSLController extends Controller
{
    public function AddLECSL()
    {
        return view('Backend.lecsl.add_lecsl');
    }

    public function AllLECSL()
    {
        return view('Backend.lecsl.all_lecsl');
    }
}
