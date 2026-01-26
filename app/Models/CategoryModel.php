<?php

namespace App\Models;

use DB;
use Illuminate\Database\Eloquent\Model;

class CategoryModel extends Model
{
    public static function get_data($data)
    {

        $products = Product::join('categories', 'products.id_category', '=', 'categories.id')
            ->where('categories.name_category', $data)
            ->select('products.*', 'categories.name_category as category_name')
            ->get()
            ->toArray();
        return $products;

    }

   
}
