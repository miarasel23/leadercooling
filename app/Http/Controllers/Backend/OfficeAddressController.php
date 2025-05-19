<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class OfficeAddressController extends Controller
{
    public function AddOfficeAddress()
    {
        return view('Backend.address_setup.add_address');
    }

    public function AllOfficeAddress()
    {
        return view('Backend.address_setup.all_address');
    }
}
