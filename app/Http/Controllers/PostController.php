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
        $post = Post::create([
            'title' => $request->title,
            'content' => $request->content,
        ]);
        $posts = Post::all();

        return response()->json([
            'success' => true,
            'posts' => $post,
            'message' => 'Пост успешно создан'
        ]);
    }

    public function delete(Request $request)
    {
        Post::find(id: $request->id)->delete();
        return response()->json([
            'success' => true,
            'message' => $request->id
        ]);
    }
}
