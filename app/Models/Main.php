<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Main extends Model
{
     public static function get_data()
    {
        return  json_decode(file_get_contents("https://fakestoreapi.com/products"), true);;
    }
}
