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
        return view('Backend.product.all_product');
    }

    public function StoreProduct(Request $request)
    {
        dd($request);
        // Single Image
        if ($request->hasFile('Product_Image')) {
            $productImage = $request->file('Product_Image');
            $productImageName = time() . '_' . $productImage->getClientOriginalName();
            $productImage->move(public_path('upload/product/'), $productImageName);
        } else {
            return back()->with('error', 'No Product Image uploaded');
        }

        // Multiple Images
        $multiImages = [];
        if ($request->hasFile('product_multi_image')) {
            foreach ($request->file('product_multi_image') as $file) {
                $name = time() . '_' . $file->getClientOriginalName();
                $file->move(public_path('upload/product/'), $name);
                $multiImages[] = $name;
            }
        }

        Product::create([
            'product_name' => $request->product_name,
            'product_description' => $request->product_description,
            'Product_Image' => $productImageName,
            'product_multi_image' => json_encode($multiImages),
        ]);
        $notification = array(
            'message' => 'Product Inserted Successfully !',
            'alert-type' => 'success'
        );
        return redirect()->route('all.product')->with($notification);
    }
}
