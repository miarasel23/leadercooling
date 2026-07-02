<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function AddProduct()
    {
        return view('Backend.product.add_product');
    }

    public function AllProduct()
    {
        $all_get = Product::all();
        return view('Backend.product.all_product',compact('all_get'));
    }

    public function StoreProduct(Request $request)
    {
        $data=new Product();
        $data->canonical=$request->canonical;
        $data->meta_title=$request->meta_title;
        $data->meta_description=$request->meta_description;
        $data->product_name=$request->product_name;
        $data->product_description=$request->product_description;
        $data->product_multi_image=$request->product_multi_image ?? null;
        if($request->file('Product_Image'))
        {
            $file= $request->file('Product_Image');
            $fileName= date('YmdHi').$file->getClientOriginalName();
            $file->move(public_path('upload/product'),$fileName);
            $data['Product_Image']=$fileName;
        }

        // dd($request);
        $data->save();

        $notification= array(
            'message'=>'Product Inserted Successfully !',
            'alert-type' =>'success'
        );
        return redirect()->route('all.product')->with($notification);
    }

    public function EditProduct($id)
    {
        $edit_product = Product::findOrFail($id);
        return view('Backend.product.edit_product',compact('edit_product'));
    }

    public function UpdateProduct(Request $request)
    {
        $product_id=$request->id;
        $old_img=$request->old_image;
        $data= Product::findOrFail($product_id);
        $data->product_name=$request->product_name;
        $data->product_description=$request->product_description;
        $data->canonical=$request->canonical;
        $data->meta_title=$request->meta_title;
        $data->meta_description=$request->meta_description;
        if($request->file('Product_Image'))
        {
            $file= $request->file('Product_Image');
            $fileName= date('YmdHi').$file->getClientOriginalName();
            $file->move(public_path('upload/product'),$fileName);
            $data['Product_Image']=$fileName;
        }
        if(file_exists($old_img)){
            unlink($old_img);
        }
        $data->update();

        $notification= array(
            'message'=>'Product Updated Successfully!',
            'alert-type' =>'success'
        );
        return redirect()->route('all.product')->with($notification);
    }

    public function DeleteProduct($id)
    {
        Product::findOrFail($id)->delete();
        $notification= array(
            'message'=>'Product Deleted Successfully !',
            'alert-type' =>'success'
        );
        return redirect()->back()->with($notification);
    }
}
