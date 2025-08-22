@extends('layouts.app')

@section('content')
    <div class="container">
        <h1>Editor Posts</h1>
        <a href="{{ route('admin.users') }}" class="btn btn-secondary mb-3">Back to Users</a>
        @if($editorPosts->isEmpty())
            <p>No posts by editors available.</p>
        @else
            <table class="table">
                <thead>
                    <tr>
                        <th>Title</th>
                        <th>Author</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($editorPosts as $post)
                        <tr>
                            <td><a href="{{ route('posts.show', $post) }}">{{ $post->title }}</a></td>
                            <td>{{ $post->user->name }}</td>
                            <td>
                                @if(Gate::allows('edit-posts'))
                                    <a href="{{ route('admin.posts.edit', $post) }}" class="btn btn-sm btn-warning">Edit</a>
                                @endif
                                @if(Gate::allows('archive-posts'))
                                    <form action="{{ route('admin.posts.destroy', $post) }}" method="POST" style="display:inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this post?')">Delete</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>
@endsection
