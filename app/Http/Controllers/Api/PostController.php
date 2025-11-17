<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Post;
use Illuminate\Http\Request;

class PostController extends Controller
{
    // show all posts
    public function index()
    {
        $posts = Post::with('user', 'category')
            ->where('status', 'published')
            ->paginate(10);

        return response()->json($posts);
    }

    //  show specific post
    public function show($id)
    {
        $post = Post::with('user', 'category', 'comments.user')->find($id);

        if (!$post) {
            return response()->json(['message' => 'Post not found'], 404);
        }

        return response()->json($post);
    }
}
