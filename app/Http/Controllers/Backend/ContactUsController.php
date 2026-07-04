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
        $get_meta = ContactMeta::orderBy('id','DESC')->get();
        $get_contact = ContactUs::findOrFail(1);
        // dd($get_contact);
        return view('Backend.contact.add_contact',compact('get_meta','get_contact'));
    }

    public function AllContactUs()
    {
        $AllData = ContactUs::all();
        $get_meta = ContactMeta::orderBy('id','DESC')->get();
        return view('Backend.contact.all_contact',compact('AllData','get_meta'));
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
        $AllData = ContactInfo::latest()->get();
        return view('Backend.contact.all_contact_info', compact('AllData'));
    }

    public function StoreContactInfo(Request $request)
    {
        $data = new ContactInfo();
        $data->user_name=$request->user_name;
        $data->phone_number=$request->phone_number ?? 'N/A';
        $data->email_address=$request->email_address;
        $data->question=$request->question;

        $data->save();

        return redirect()->back()->with('success', 'Our team will be in contact with you.');

    }

    public function UpdateContactMeta(Request $request)
    {
        $oldCheck = ContactMeta::where('page', $request->page)->first();
        if ($oldCheck) {
        $oldCheck->page=$request->page;
        $oldCheck->meta_title=$request->meta_title;
        $oldCheck->canonical=$request->canonical;
        $oldCheck->meta_description=$request->meta_description;
        $oldCheck->update();
        }else{
        $oldCheck= new ContactMeta();
        $oldCheck->page=$request->page;
        $oldCheck->meta_title=$request->meta_title;
        $oldCheck->canonical=$request->canonical;
        $oldCheck->meta_description=$request->meta_description;
        $oldCheck->save();
        }
        $notification= array(
            'message'=>$oldCheck->page.'Meta save Successfully!',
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
    public function DeleteContactInfo($id)
    {
        $contact = ContactInfo::findOrFail($id);
        $contact->delete();

        $notification= array(
            'message'=>'Lead Deleted Successfully!',
            'alert-type' =>'success'
        );
        return redirect()->back()->with($notification);
    }
}
