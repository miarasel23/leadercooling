<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ContactUsController extends Controller
{
    public function AddContactUs()
    {
        return view('Backend.contact.add_contact');
    }

    public function AllContactUs()
    {
        return view('Backend.contact.all_contact');
    }
}
