<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;


class PostController extends Controller
{

    public function index()
    {
        $posts = Post::all_post();
        return view('posts', compact("posts"));
    }


    public function create(Request $request)
    {
        Post::create_post($request);
        $posts = Post::all_post();

        $html = view('partials.PostsAjaxList', compact('posts'))->render();

        return response()->json([
            'success' => true,
            'html' => $html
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
