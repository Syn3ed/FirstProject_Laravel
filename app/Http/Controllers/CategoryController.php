<?php

namespace App\Http\Controllers;

use App\Models\CategoryModel;
use Illuminate\Http\Request;

class CategoryController extends Controller
{

    public function get_products(Request $request, $category)
    {
        $products = CategoryModel::get_data($category);
        return view('product_card', compact('products'));
    }
}
