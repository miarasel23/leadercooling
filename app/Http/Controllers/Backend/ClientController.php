<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Client;
use App\Models\ContactMeta;

class ClientController extends Controller
{
    public function AddClient()
    {
        
        return view('Backend.client.add_client',compact('get_meta'));
    }

    public function AllClient()
    {
        $data = Client::all();
        return view('Backend.client.all_client',compact('data'));
    }

    public function StoreClient(Request $request)
    {
        $data=new Client();
        $data->company_name=$request->company_name;
        $data->company_category=$request->company_category;
        if($request->file('company_logo'))
        {
            $file= $request->file('company_logo');
            $fileName= date('YmdHi').$file->getClientOriginalName();
            $file->move(public_path('upload/client_logo'),$fileName);
            $data['company_logo']=$fileName;
        }
        $data->save();

        $notification= array(
            'message'=>'New Client Inserted Successfully !',
            'alert-type' =>'success'
        );
        return redirect()->route('all.client')->with($notification);
    }

    public function DeleteClient($id)
    {
        Client::findOrFail($id)->delete();
        $notification= array(
            'message'=>'Client Deleted Successfully !',
            'alert-type' =>'success'
        );
        return redirect()->back()->with($notification);
    }
}
