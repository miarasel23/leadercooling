<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\OfficeAddressSetup;

class OfficeAddressController extends Controller
{
    public function AddOfficeAddress()
    {
        return view('Backend.address_setup.add_address');
    }

    public function AllOfficeAddress()
    {
        $data = OfficeAddressSetup::all();
        return view('Backend.address_setup.all_address',compact('data'));
    }

    public function StoreOfficeAddress(Request $request)
    {
        $data=new OfficeAddressSetup();
        $data->office_name=$request->office_name;
        $data->office_address=$request->office_address;
        $data->email_address=$request->email_address;
        $data->email_address2=$request->email_address2;
        $data->phone_number=$request->phone_number;
        $data->telephone_phone_number=$request->telephone_phone_number;
        $data->map_src=$request->map_src;
        $data->latitude=$request->latitude;
        $data->longitude=$request->longitude;
        $data->days=$request->days;
        $data->start_time=$request->start_time;
        $data->end_time=$request->end_time;

        $data->save();

        $notification= array(
            'message'=>'Office Address Setup Inserted Successfully !',
            'alert-type' =>'success'
        );
        return redirect()->route('all.office.address')->with($notification);
    }

    public function EditOfficeAddress($id)
    {
        $edit_address= OfficeAddressSetup::findOrFail($id);
        // dd($edit_address);
        return view('Backend.address_setup.edit_address',compact('edit_address'));
    }

    public function UpdateOfficeAddress(Request $request)
    {
        $address_id=$request->id;
        $data= OfficeAddressSetup::findOrFail($address_id);
        $data->office_name=$request->office_name;
        $data->office_address=$request->office_address;
        $data->email_address=$request->email_address;
        $data->email_address2=$request->email_address2;
        $data->phone_number=$request->phone_number;
        $data->telephone_phone_number=$request->telephone_phone_number;
        $data->map_src=$request->map_src;
        $data->latitude=$request->latitude;
        $data->longitude=$request->longitude;
        $data->days=$request->days;
        $data->start_time=$request->start_time;
        $data->end_time=$request->end_time;

        $data->update();

        $notification= array(
            'message'=>'Office Address Setup Updated Successfully !',
            'alert-type' =>'success'
        );
        return redirect()->route('all.office.address')->with($notification);
    }

    public function DeleteOfficeAddress($id)
    {
        OfficeAddressSetup::findOrFail($id)->delete();
        $notification= array(
            'message'=>'Office Address Setup Deleted Successfully !',
            'alert-type' =>'success'
        );
        return redirect()->back()->with($notification);
    }
}
