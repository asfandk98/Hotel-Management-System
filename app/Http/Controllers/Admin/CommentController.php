<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Comment;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    // List all comments
    public function index()
    {
        $comments = Comment::with('blog')->orderBy('created_at', 'desc')->paginate(20);
        return view('admin.comments.index', compact('comments'));
    }

    // Approve a comment
    public function approve($id)
    {
        $comment = Comment::findOrFail($id);
        $comment->status = Comment::STATUS_APPROVED;
        $comment->save();

        return redirect()->back()->with('success', 'Comment approved successfully.');
    }

    // Decline a comment
    public function decline($id)
    {
        $comment = Comment::findOrFail($id);
        $comment->status = Comment::STATUS_DECLINED;
        $comment->save();

        return redirect()->back()->with('success', 'Comment declined successfully.');
    }

    // Delete a comment
    public function destroy($id)
    {
        $comment = Comment::findOrFail($id);
        $comment->delete();

        return redirect()->back()->with('success', 'Comment deleted successfully.');
    }
}
