<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class SettingsController extends Controller
{
    public function UpdateSettings()
    {
        return view('Backend.settings.add_settings');
    }
}