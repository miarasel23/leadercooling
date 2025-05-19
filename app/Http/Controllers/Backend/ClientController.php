<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ClientController extends Controller
{
    public function AddClient()
    {
        return view('Backend.client.add_client');
    }

    public function AllClient()
    {
        return view('Backend.client.all_client');
    }
}
