<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\SocialMedia;
use Illuminate\Http\Request;

class SocialMediaController extends Controller
{
    public function AddSocialMedia()
    {
        $social_media=SocialMedia::findOrFail(1);
        // dd($social_media);
        return view('Backend.social_media.add_social_media',compact('social_media'));
    }

    public function AllSocialMedia()
    {
        return view('Backend.social_media.all_social_media');
    }

    public function UpdateSocialMedia(Request $request)
    {
        $social_id=$request->id;
        $data= SocialMedia::findOrFail($social_id);
        $data->facebook_link=$request->facebook_link;
        $data->instagram_link=$request->instagram_link;
        $data->twitter_link=$request->twitter_link;
        $data->linkedin_link=$request->linkedin_link;
        $data->google_link=$request->google_link;

        $data->update();

        $notification= array(
            'message'=>'Social Media Updated Successfully!',
            'alert-type' =>'success'
        );
        return redirect()->back()->with($notification);
    }
}
