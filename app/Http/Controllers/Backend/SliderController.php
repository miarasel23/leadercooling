<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Slider;
class SliderController extends Controller
{
    public function AddSlider()
    {
        return view('Backend.slider.slider_add');
    }

    public function SliderStore(Request $request)
    {
        $data=new Slider();
        $data->title=$request->title;
        $data->description=$request->description;
        if($request->file('slider_image'))
        {
            $file= $request->file('slider_image');
            $fileName= date('YmdHi').$file->getClientOriginalName();
            $file->move(public_path('upload/slider'),$fileName);
            $data['slider_image']=$fileName;
        }
        $data->save();

        $notification= array(
            'message'=>'Slider Inserted Successfully !',
            'alert-type' =>'success'
        );
        return redirect()->route('all.slider')->with($notification);
    }

    public function AllUSlider()
    {
        $slider = Slider::all();
        return view('Backend.slider.all_slider',compact('slider'));
    }

    public function EditSlider($id)
    {
        $slider = Slider::findOrFail($id);
        // dd($slider);
        return view('Backend.slider.edit_slider',compact('slider'));
    }

     public function UpdateSlider(Request $request)
    {
        $slider_id=$request->id;
        $old_img=$request->old_image;
        $data= Slider::findOrFail($slider_id);
        $data->title=$request->title;
        $data->description=$request->description;
        if($request->file('slider_image'))
        {
            $file= $request->file('slider_image');
            $fileName= date('YmdHi').$file->getClientOriginalName();
            $file->move(public_path('upload/slider'),$fileName);
            $data['slider_image']=$fileName;
        }
        if(file_exists($old_img)){
            unlink($old_img);
        }
        $data->update();

        $notification= array(
            'message'=>'Slider Updated Successfully !',
            'alert-type' =>'success'
        );
        return redirect()->route('all.slider')->with($notification);
    }

    public function DeleteSlider($id)
    {
        Slider::findOrFail($id)->delete();
        $notification= array(
            'message'=>'Slider Deleted Successfully !',
            'alert-type' =>'success'
        );
        return redirect()->back()->with($notification);
    }
}
