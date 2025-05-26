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
}
