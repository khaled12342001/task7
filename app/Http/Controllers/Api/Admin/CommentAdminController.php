<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Comment;
use App\Services\CommentService;

class CommentAdminController extends Controller
{
    private $commentService;

    public function __construct(CommentService $commentService)
    {
        $this->commentService = $commentService;
    }
    // show all comments
    public function index()
    {
        return response()->json($this->commentService->getAll());
    }

    //  approve to comment
    public function approve($id)
    {
        $comment = $this->commentService->approve($id);

        if (!$comment) {
            return response()->json(['message' => 'Comment not found'], 404);
        }

        return response()->json(['message' => 'Comment approved successfully']);
    }

    // delete any comment
    public function destroy($id)
    {
        $deleted = $this->commentService->delete($id);

        if (!$deleted) {
            return response()->json(['message' => 'Comment not found'], 404);
        }

        return response()->json(['message' => 'Comment deleted successfully']);
    }
}
