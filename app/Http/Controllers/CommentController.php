<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Comment;
use Illuminate\Http\Request;
use App\Notifications\NewCommentNotification;

class CommentController extends Controller
{
    //
    public function store(Request $request)
{
    $comment = new Comment();
    $comment->user_id = auth()->id();
    $comment->post_id = $request->post_id;
    $comment->parent_id = $request->parent_id;
    $comment->body = $request->body;
    $comment->save();

    $post = Post::find($request->post_id);

    // Notify post owner
    if ($comment->parent_id === null && $post->user_id !== auth()->id()) {
        $post->user->notify(new NewCommentNotification($comment, 'new'));
    }

    // Notify parent comment owner
    if ($comment->parent_id !== null) {
        $parentComment = Comment::find($comment->parent_id);
        if ($parentComment && $parentComment->user_id !== auth()->id()) {
            $parentComment->user->notify(new NewCommentNotification($comment, 'reply'));
        }
    }

    return back()->with('success', 'Comment posted.');
}

}
