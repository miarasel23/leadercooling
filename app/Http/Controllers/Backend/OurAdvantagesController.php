<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Advantages;

class OurAdvantagesController extends Controller
{
    public function AddOurAdvantages()
    {
        return view('Backend.Oadvantages.add_advantages');
    }

    public function AllOurAdvantages()
    {
        $data = Advantages::all();
        return view('Backend.Oadvantages.all_advandages',compact('data'));
    }

    public function StoreOurAdvantages(Request $request)
    {
        $data=new Advantages();
        $data->advantages_title=$request->advantages_title;
        $data->advantages_name=$request->advantages_name;
        $data->advantages_description=$request->advantages_description;

        $data->save();

        $notification= array(
            'message'=>'Our Advantages Inserted Successfully !',
            'alert-type' =>'success'
        );
        return redirect()->route('all.our.advantages')->with($notification);
    }

}
