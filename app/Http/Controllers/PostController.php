<?php

namespace App\Http\Controllers;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;

class PostController extends Controller {
    public function index() {
        $posts = Post::all();  // Non-archived
        return view('posts.index', compact('posts'));
    }

    public function show(Post $post) {
        return view('posts.show', compact('post'));
    }

    public function create() {
        Gate::authorize('create-posts');
        return view('posts.create');
    }

    public function store(Request $request) {
        Gate::authorize('create-posts');
        $request->validate(['title' => 'required', 'content' => 'required']);
        Post::create(['title' => $request->title, 'content' => $request->content, 'user_id' => Auth::id()]);
        return redirect()->route('posts.index');
    }

    public function edit(Post $post) {
        Gate::authorize('edit-posts');
        return view('posts.edit', compact('post'));
    }

    public function update(Request $request, Post $post) {
        Gate::authorize('edit-posts');
        $request->validate(['title' => 'required', 'content' => 'required']);
        $post->update($request->only('title', 'content'));
        return redirect()->route('posts.index');
    }

    public function destroy(Post $post) {
        Gate::authorize('archive-posts');
        $post->delete();  // Soft delete (archive)
        return redirect()->route('posts.index');
    }

    public function forceDestroy($id) {
        Gate::authorize('permanent-delete-posts');
        $post = Post::withTrashed()->findOrFail($id);
        $post->forceDelete();  // Permanent delete
        return redirect()->route('admin.posts.archived');
    }

    public function restore($id) {
        Gate::authorize('admin-access');
        $post = Post::onlyTrashed()->findOrFail($id);
        $post->restore();
        return redirect()->route('admin.posts.archived');
    }
}
