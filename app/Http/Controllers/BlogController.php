<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use App\Models\Comment;
use Illuminate\Http\Request;

class BlogController extends Controller
{
    /**
     * Show single blog detail with comments
     */
    public function show($slug)
    {
        $blog = Blog::where('slug', $slug)
            ->with(['comments' => function ($query) {
                $query->latest(); // show latest comments first
            }])
            ->firstOrFail();

        return view('blog.details', compact('blog'));
    }

    /**
     * Store comment for a blog
     */
    public function comment(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|max:150',
            'message' => 'required|string|max:1000',
        ]);

        Comment::create([
            'blog_id' => $id,
            'name'    => $request->name,
            'email'   => $request->email,
            'message' => $request->message,
             'status' => \App\Models\Comment::STATUS_PENDING, // string, not 0
        ]);

       // Store visitor email in session to show pending comment only for them
    session(['visitor_email' => $request->email]);

    return redirect()->back()->with('success', 'Your comment has been submitted and is waiting for admin approval.');
    }
}
