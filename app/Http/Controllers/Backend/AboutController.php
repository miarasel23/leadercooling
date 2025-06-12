<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\AboutMeta;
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
        return view('Backend.about.all_about', compact('data'));
    }

    public function StoreAbout(Request $request)
    {
        $data = new AboutUs();
        $data->about_name = $request->about_name;
        $data->about_description = $request->about_description;
        if ($request->file('about_image')) {
            $file = $request->file('about_image');
            $fileName = date('YmdHi') . $file->getClientOriginalName();
            $file->move(public_path('upload/about'), $fileName);
            $data['about_image'] = $fileName;
        }
        $data->save();

        $notification = array(
            'message' => 'About Inserted Successfully !',
            'alert-type' => 'success'
        );
        return redirect()->route('all.about')->with($notification);
    }

    public function UpdateAboutMeta(Request $request)
    {
        $meta_id=$request->id;
        $data= AboutMeta::findOrFail($meta_id);
        $data->meta_title=$request->meta_title;
        $data->meta_description=$request->meta_description;

        $data->update();

        $notification= array(
            'message'=>'About Meta Updated Successfully!',
            'alert-type' =>'success'
        );
        return redirect()->route('all.about')->with($notification);
    }

    public function EditAbout($id)
    {
        $edit_about = AboutUs::findOrFail(1);
        return view('Backend.about.edit_about',compact('edit_about'));
    }

    public function UpdateAbout(Request $request)
    {
        $about_id=$request->id;
        $old_img=$request->old_image;
        $data= AboutUs::findOrFail($about_id);
        $data->about_name=$request->about_name;
        $data->about_description=$request->about_description;
        if($request->file('about_image'))
        {
            $file= $request->file('about_image');
            $fileName= date('YmdHi').$file->getClientOriginalName();
            $file->move(public_path('upload/about'),$fileName);
            $data['about_image']=$fileName;
        }
        if(file_exists($old_img)){
            unlink($old_img);
        }
        $data->update();

        $notification= array(
            'message'=>'About Us Updated Successfully!',
            'alert-type' =>'success'
        );
        return redirect()->route('all.about')->with($notification);
    }
}