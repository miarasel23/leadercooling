<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\AboutUs;

class AboutController extends Controller
{
    public function AddAbout()
    {
        return view('Backend.about.add_about');
    }

    public function AllAbout()
    {
        $data = AboutUs::all();
        return view('Backend.about.all_about',compact('data'));
    }

    public function StoreAbout(Request $request)
    {
        $data=new AboutUs();
        $data->about_name=$request->about_name;
        $data->about_description=$request->about_description;
        if($request->file('about_image'))
        {
            $file= $request->file('about_image');
            $fileName= date('YmdHi').$file->getClientOriginalName();
            $file->move(public_path('upload/about'),$fileName);
            $data['about_image']=$fileName;
        }
        $data->save();

        $notification= array(
            'message'=>'About Inserted Successfully !',
            'alert-type' =>'success'
        );
        return redirect()->route('all.about')->with($notification);
    }

}
