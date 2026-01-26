<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Main extends Model
{
    public static function get_data()
    {
        $products = Product::join('categories', 'products.id_category', '=', 'categories.id')
            ->select('products.*', 'categories.name_category as category_name')
            ->get()
            ->toArray();
        return $products;

    }
}
