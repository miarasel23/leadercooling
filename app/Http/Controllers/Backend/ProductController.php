<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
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
}
