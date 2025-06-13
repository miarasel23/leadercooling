<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ContactUs;
use App\Models\ContactInfo;
use App\Models\ContactMeta;

class ContactUsController extends Controller
{
    public function AddContactUs()
    {
        $get_meta = ContactMeta::findOrFail(1);
        $get_contact = ContactUs::findOrFail(1);
        // dd($get_contact);
        return view('Backend.contact.add_contact',compact('get_meta','get_contact'));
    }

    public function AllContactUs()
    {
        $AllData = ContactUs::all();
        return view('Backend.contact.all_contact',compact('AllData'));
    }

    public function StoreContactUs(Request $request)
    {
        $data = new ContactUs();
        $data->title=$request->title;
        $data->description=$request->description;

        $data->save();

        $notification= array(
            'message'=>'Contact Us Inserted Successfully !',
            'alert-type' =>'success'
        );
        return redirect()->route('all.contact.us')->with($notification);
    }

    public function AllContactInfo()
    {
        return view('Backend.contact.all_contact_info');
    }

    public function StoreContactInfo(Request $request)
    {
        $data = new ContactInfo();
        $data->user_name=$request->user_name;
        $data->phone_number=$request->phone_number;
        $data->email_address=$request->email_address;
        $data->question=$request->question;

        $data->save();

        $notification= array(
            'message'=>'Contact Info Inserted Successfully !',
            'alert-type' =>'success'
        );
        return redirect()->route('all.contact.info')->with($notification);

    }

    public function UpdateContactMeta(Request $request)
    {
        $contact_id=$request->id;
        $data= ContactMeta::findOrFail($contact_id);
        $data->meta_title=$request->meta_title;
        $data->meta_description=$request->meta_description;

        $data->update();

        $notification= array(
            'message'=>'Contact Meta Updated Successfully!',
            'alert-type' =>'success'
        );
        return redirect()->route('all.contact.us')->with($notification);
    }

    public function UpdateContactUs(Request $request)
    {
        $contact_us_id=$request->id;
        $data= ContactUs::findOrFail($contact_us_id);
        $data->title=$request->title;
        $data->description=$request->description;

        $data->update();

        $notification= array(
            'message'=>'Contact Us Updated Successfully!',
            'alert-type' =>'success'
        );
        return redirect()->route('all.contact.us')->with($notification);
    }
}