<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class MainController extends Controller
{
    public function all_products()
    {
       $products = Product::with('category:id,name')->get()->toArray();
        return view('product_card', compact('products'));
    }

}
