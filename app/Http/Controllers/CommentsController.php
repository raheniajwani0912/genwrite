<?php

namespace App\Http\Controllers;

use App\Http\Requests\CommentRequest;
use App\Models\Comment;
use App\Models\Post;
use GuzzleHttp\Client;
use Illuminate\Http\Request;
use Log;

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
        $commentText = $request->input('body');
        $isAbusive = $this->checkCommentsWithAI($commentText);
        if ($isAbusive === 'true') {
            return redirect()->back()->with('error', 'Your comment contains inappropriate content.');
        }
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

    private function generatePromptForComment($comment) {
        return <<<PROMPT
    Analyze the following text and determine whether it contains abusive, offensive, or inappropriate language.
    Return only "true" if the text contains abusive language and "false" otherwise.
    Do not return any additional text, explanation, or JSON formatting.

    Text: "$comment"

    Response format:
    true
    OR
    false
    PROMPT;
    }

    private function checkCommentsWithAI($comment) {
        $apiKey = env('GEMINI_API_KEY');
        $url = "https://generativelanguage.googleapis.com/v1beta/models/gemini-2.0-flash:generateContent?key={$apiKey}";

        $prompt = $this->generatePromptForComment($comment);
        $client = new Client();

        $payload = [
            'contents' => [
                [
                    'parts' => [[
                        'text' => $prompt
                    ]]
                ]
            ]
        ];

        try {
            $response = $client->post($url, [
                'json' => $payload,
                'headers' => ['Content-Type' => 'application/json']
            ]);

            if ($response->getStatusCode() === 200) {
                $responseData = json_decode($response->getBody(), true);

                $aiResponseText = strtolower(trim($responseData['candidates'][0]['content']['parts'][0]['text'] ?? ''));
                return $aiResponseText;
            }
        } catch (\Exception $e) {
            Log::error("Exception from AI: " . $e->getMessage());
            return false;
        }

        return false;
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
