<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class SocialMediaController extends Controller
{
    public function AddSocialMedia()
    {
        return view('Backend.social_media.add_social_media');
    }

    public function AllSocialMedia()
    {
        return view('Backend.social_media.all_social_media');
    }
}
