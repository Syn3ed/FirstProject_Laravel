<?php

namespace App\Http\Controllers;

use App\Models\Main;
use Illuminate\Http\Request;

class MainController extends Controller
{
    public function all_products()
    {
        $products = Main::get_data();
        return view('product_card', compact('products'));
    }

}
