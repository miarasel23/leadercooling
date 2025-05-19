<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ChooseSetupController extends Controller
{
    public function AddCategory()
    {
        return view('Backend.choose_setup.add_choose_category');
    }

    public function AllCategory()
    {
        return view('Backend.choose_setup.all_choose_category');
    }

    public function AddChooseSetup()
    {
        return view('Backend.choose_setup.add_choose_setup');
    }

    public function AllChooseSetup()
    {
        return view('Backend.choose_setup.all_choose_setup');
    }
}
