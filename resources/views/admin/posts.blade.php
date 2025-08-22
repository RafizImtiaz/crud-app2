@extends('layouts.app')

@section('content')
    <div class="container">
        <h1>Manage Posts</h1>
        <a href="{{ route('admin.archived') }}" class="btn btn-secondary mb-3">View Archived Posts</a>
        @if(Gate::allows('create-posts'))
            <a href="{{ route('posts.create') }}" class="btn btn-primary mb-3">Create New Post</a>
        @endif

        @if($posts->isEmpty())
            <p>No posts available.</p>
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
                    @foreach($posts as $post)
                        <tr>
                            <td><a href="{{ route('posts.show', $post) }}">{{ $post->title }}</a></td>
                            <td>{{ $post->user->name }}</td>
                            <td>
                                @if(Gate::allows('edit-posts'))
                                    <a href="{{ route('posts.edit', $post) }}" class="btn btn-sm btn-warning">Edit</a>
                                @endif
                                @if(Gate::allows('archive-posts'))
                                    <form action="{{ route('posts.destroy', $post) }}" method="POST" style="display:inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to archive this post?')">Archive</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>
@endsections
