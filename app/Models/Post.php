<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Http\Request;
use PDO;
/*
* @proerty str $content
*/
class Post extends Model
{
    
    use SoftDeletes;

    protected $guarded = [];

    // use DTO
    public static function create_post($request)
    {
        return Post::create([
            'title' => $request->title,
            'content' => $request->content,
        ]);
    }

    public static function delete_post($id)
    {
        Post::find(id: $id)->delete();
    }
}
