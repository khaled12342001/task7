<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorePostRequest;
use App\Models\Post;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
use App\Services\PostService;

class PostAdminController extends Controller
{
    private $postService;

    public function __construct(PostService $postService)
    {
        $this->postService = $postService;
    }
    // show all post
    public function index()
    {
        return response()->json($this->postService->getAll());
    }
    // add new post
    public function store(StorePostRequest $request)
{
    $post = $this->postService->create(
        $request->validated(),
        $request->file('image')
    );

    return response()->json(['message' => 'Post created successfully', 'post' => $post], 201);
}

    // update post
    public function update(StorePostRequest $request, $id)
    {
        $post = $this->postService->update(
            $id,
            $request->validated(),
            $request->file('image')
        );

        if (!$post) {
            return response()->json(['message' => 'Post not found'], 404);
        }

        return response()->json(['message' => 'Post updated successfully', 'post' => $post]);
    }

    
    // delete post
    public function destroy($id)
    {
        $deleted = $this->postService->delete($id);

        if (!$deleted) {
            return response()->json(['message' => 'Post not found'], 404);
        }

        return response()->json(['message' => 'Post deleted successfully']);
    }

    
}


