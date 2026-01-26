<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;


class PostController extends Controller
{

    public function index()
    {
        $posts = Post::all();
        return view('posts', compact("posts"));
    }


    public function create(Request $request)
    {
        $post = Post::create_post($request);
        $posts = Post::all();
        // $posts->content;

        return response()->json([
            'success' => true,
            'posts' => $post,
            'message' => 'Пост успешно создан'
        ]);
    }

    public function delete(Request $request)
    {
        Post::delete_post($request->id);
        return response()->json([
            'success' => true,
            'message' => $request->id
        ]);
    }
}
