<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CategoryModel extends Model
{
    public static function get_data($data)
    {
        
        return  json_decode(file_get_contents("https://fakestoreapi.com/products/category/$data"), true);;
    }
}
