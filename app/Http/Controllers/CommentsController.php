<?php

namespace App\Http\Controllers;

use App\Http\Requests\CommentRequest;
use App\Models\Comment;
use App\Models\Post;
use Illuminate\Http\Request;

class CommentsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $posts = Post::latest()->paginate(10);
        return view('frontend.blog', compact('posts'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('frontend.home');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(CommentRequest $request)
    {
        Comment::create($request->validated());
        return redirect()->route('frontend.home')
                         ->with('success','Approval request has been sent');
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $post = Post::with('author', 'tags', 'comments')->findOrFail($id);
        return view('frontend.blog.show', compact('post'));

    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Comment $comment)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Comment $comment)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Comment $comment)
    {
        //
    }

    public function reply(Request $request, Comment $comment)
    {
        $reply = new Comment();
        $reply->name = auth()->user()->name;
        $reply->body = $request->body;
        $reply->post_id = $request->post_id;
        $reply->reply_id = $request->reply_id;
        $reply->save();

        return redirect()->back()->with('success', 'Reply submitted successfully.');
    }

    public function notifications(Request $request){
        $posts = Post::latest()->paginate(10);
        $comments = Comment::all();
        return view('admin.notifications.index', compact(
            'posts',
            'comments'
        ));
    }

    public function approve(Comment $comment){
        $comment->update(['is_approved' => 1]);
        $comment->save();
        return redirect()->back()->with('success', 'Comment approved successfully');
    }

    public function disapprove(Comment $comment){
        $comment->update(['is_approved' => 0]);
        $comment->save();
        return redirect()->route('admin.notifications')->with('success', 'Comment disapproved successfully.');
    }

}
