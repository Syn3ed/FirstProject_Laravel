<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use PDO;

class Post extends Model
{
    //
    use SoftDeletes;

    protected $guarded = [];


    public static function all_post()
    {
        return Post::all();
    }

    public static function create_post($request)
    {
        Post::create([
            'title' => $request->title,
            'content' => $request->content,
        ]);
       
    }

    public static function delete_post($id)
    {
        Post::find(id: $id)->delete();
    }
}
