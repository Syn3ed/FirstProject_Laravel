<?php

namespace App\Http\Controllers;

use App\Models\CategoryModel;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class CategoryController extends Controller
{

    public function get_products(Request $request, $category)
    {
       $products = Product::where('category_id', $category)->with('category')->get()->toArray();
       
        return view('product_card', compact('products'));
    }
}

