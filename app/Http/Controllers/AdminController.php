<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class AdminController extends Controller
{
    public function __construct()
    {
        $this->middleware(function ($request, $next) {
            Gate::authorize('admin-access');
            return $next($request);
        });
    }

    public function users()
    {
        $users = User::all();
        return view('admin.users', compact('users'));
    }

    // Edit user page
    public function editUser(User $user)
    {
        return view('admin.users.edit', compact('user'));
    }

    public function updateUser(Request $request, User $user)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'role' => 'required|in:admin,editor,user',
        ]);

        $user->update($request->only('name', 'email', 'role'));

        return redirect()->route('admin.users')->with('success', 'User updated successfully.');
    }

    public function destroyUser(User $user)
    {
        if ($user->role === 'admin') {
            return back()->withErrors('Cannot delete admin users.');
        }

        $user->delete();

        return redirect()->route('admin.users')->with('success', 'User deleted successfully.');
    }

    public function updateRole(Request $request, User $user)
    {
        $request->validate(['role' => 'required|in:admin,editor,user']);
        $user->update(['role' => $request->role]);
        return redirect()->route('admin.users');
    }

    public function posts()
    {
        $posts = Post::all(); // Current posts
        return view('admin.posts', compact('posts'));
    }

    public function archivedPosts()
    {
        $archived = Post::onlyTrashed()->get();
        return view('admin.archived', compact('archived'));
    }

    // Manage editor posts with edit/delete options
    public function editorPosts()
    {
        $editorPosts = Post::whereHas('user', function ($query) {
            $query->where('role', 'editor');
        })->get();
        return view('admin.editor_posts', compact('editorPosts'));
    }

    // Handle edit action for a post (redirect to posts.edit route)
    public function editPost(Post $post)
    {
        return redirect()->route('posts.edit', $post);
    }

    // Handle delete action for a post
    public function destroyPost(Post $post)
    {
        Gate::authorize('archive-posts');
        $post->delete();
        return redirect()->route('admin.editor.posts')->with('success', 'Post archived successfully.');
    }
}
