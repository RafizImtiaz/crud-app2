@extends('layouts.app')
@section('content')
    <h1>Posts</h1>
    @auth
        @if(Gate::allows('create-posts'))
            <a href="{{ route('posts.create') }}">Create Post</a>
        @endif
    @endauth
    @foreach($posts as $post)
        <div>
            <h2><a href="{{ route('posts.show', $post) }}">{{ $post->title }}</a></h2>
            <p>{{ $post->content }}</p>
            @auth
                @if(Gate::allows('edit-posts'))
                    <a href="{{ route('posts.edit', $post) }}">Edit</a>
                @endif
                @if(Gate::allows('archive-posts'))
                    <form action="{{ route('posts.destroy', $post) }}" method="POST">
                        @csrf @method('DELETE')
                        <button type="submit">Archive</button>
                    </form>
                @endif
            @endauth
        </div>
    @endforeach
@endsection
