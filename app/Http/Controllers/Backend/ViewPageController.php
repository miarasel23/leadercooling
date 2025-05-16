<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ViewPageController extends Controller
{
        public function AllCertificateRegister(){

        return view('Backend.acr.all_certificate_register');

    }

    public function AllUserCertificate(){

        return view('Backend.acr.all_user_certificate');
    }

    public function DownloadCertificate(){
        return view('Backend.download_certificate.data_table');
    }
    public function AllCertificateName(){
        return view('Backend.acr.all_certificate_name');
    }

    public function ViewCertificate()
    {
        return view('backend.certificate.view');
    }
}
