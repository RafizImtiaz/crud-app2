<?php
namespace App\Http\Controllers;
use App\Models\Comment;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;

class CommentController extends Controller {
    public function store(Request $request, Post $post) {
        Gate::authorize('comment-posts');
        $request->validate(['body' => 'required']);
        Comment::create(['body' => $request->body, 'post_id' => $post->id, 'user_id' => Auth::id()]);
        return back();
    }
}
