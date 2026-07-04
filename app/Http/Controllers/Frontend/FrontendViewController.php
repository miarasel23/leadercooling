<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ContactUs;
use App\Models\AboutUs;
use App\Models\Client;
use App\Models\ContactMeta;
use App\Models\OfficeAddressSetup;
use App\Models\Product;
use App\Models\Slider;
use Illuminate\Support\Facades\Storage;

class FrontendViewController extends Controller
{
    public function Home()
    {
        $data = Client::get();
        $product = Product::limit(9)->get();
        $office_location = OfficeAddressSetup::limit(3)->get();
        $slider = Slider::get();
        $meta = ContactMeta::where('page', 'home')->first();

        $path = public_path('Frontend/PhotoGellary/HomePage');

        // Get only files (not folders)
        $files = array_diff(scandir($path), ['.', '..']);


        return view('Frontend.index',compact('data','product','office_location','slider','meta','files'));
    }


     public function PhotoGallery()
    {

        $meta = ContactMeta::where('page', 'photo-gallary')->first();
        $path = public_path('Frontend/PhotoGellary/HomePage');
        if(!empty($path)){
          $files =array_diff(scandir($path), ['.', '..']);
        }else{
          $files =[];
        }


        $photosPagePath = public_path('Frontend/PhotoGellary/PhotoGallaryPage');
        $rii = new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator($photosPagePath));
        $photos = [];

        foreach ($rii as $file) {
            if ($file->isDir()) continue;

            $ext = strtolower($file->getExtension());
            $relativePath = str_replace(public_path() . DIRECTORY_SEPARATOR, '', $file->getPathname());
            $relativePath = str_replace('\\', '/', $relativePath);

            $photos[] = [
                'path' => $relativePath,
                'type' => in_array($ext, ['mp4', 'mov', 'avi', 'webm']) ? 'video' : 'image',
            ];
        }


        // $photosPagePath = public_path('Frontend/PhotoGellary/PhotoGallaryPage');
        // if(!empty($photosPagePath)){
        //   $photos =array_diff(scandir($photosPagePath), ['.', '..']);
        // }else{
        //   $photos =[];
        // }





        return view('Frontend.Pages.photo_gallary',compact('meta','files','photos'));
    }

    public function AboutUs()
    {
        $data = AboutUs::get();
        $meta = ContactMeta::where('page', 'about')->first();
        // dd($data);
        return view('Frontend.Pages.about_us',compact('data','meta'));
    }

    public function Product()
    {
        $all_product = Product::all();
        $meta = ContactMeta::where('page', 'product')->first();
        return view('Frontend.Pages.product',compact('all_product','meta'));
    }

    public function ContactUs()
    {
        $GetData = ContactUs::get();
        $office_location_address = OfficeAddressSetup::all();
        $meta = ContactMeta::where('page', 'contact')->first();
        return view('Frontend.Pages.contact_us',compact('GetData','office_location_address','meta'));
    }

    public function ProductDetails($id)
    {
        $find_product =Product::findOrFail($id);

        // dd($find_product);
        return view('Frontend.Pages.product_details',compact('find_product'));
    }
}
