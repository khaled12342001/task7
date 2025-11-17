<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreCommentRequest;
use Illuminate\Http\Request;
use App\Models\Comment;
use App\Models\Post;
use Illuminate\Support\Facades\Auth;

class CommentController extends Controller
{

    //Add comment

     public function store(StoreCommentRequest $request, $postId)
    {

        $post = Post::find($postId);

        if (!$post) {
            return response()->json(['message' => 'Post not found'], 404);
        }
        $data = $request->validated();
        $comment = Comment::create([
            'body' => $data['body'],
            'post_id' => $postId,
            'user_id' => Auth::id(),
        ]);

        return response()->json([
            'message' => 'Comment added successfully',
            'comment' => $comment
        ], 201);
    }

    // Delete user comment
    public function destroy($id)
    {
        $comment = Comment::where('id', $id)
            ->where('user_id', Auth::id()) 
            ->first();

        if (!$comment) {
            return response()->json(['message' => 'Comment not found or unauthorized'], 404);
        }

        $comment->delete();

        return response()->json(['message' => 'Comment deleted successfully']);
    }
}
