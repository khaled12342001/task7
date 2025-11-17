<?php

namespace App\Services;
use App\Models\Comment;

class CommentService
{
    
    public function getAll()
    {
        return Comment::with('user', 'post')->get();
    }

    public function approve($id)
    {
        $comment = Comment::find($id);

    if (!$comment) {
        return null; 
    }

    $comment->status = 'published';
    $comment->save();

    return $comment;
    }

    public function delete($id)
    {
        $comment = Comment::find($id);

        if (!$comment) {
            return false;
        }

        $comment->delete();
        return true;
    }
}
