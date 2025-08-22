@extends('layouts.app')
@section('content')
    <h1>{{ $post->title }}</h1>
    <p>{{ $post->content }}</p>
    <h2>Comments</h2>
    @foreach($post->comments as $comment)
        <p>{{ $comment->body }} - by {{ $comment->user->name }}</p>
    @endforeach
    @auth
        @if(Gate::allows('comment-posts'))
            <form action="{{ route('comments.store', $post) }}" method="POST">
                @csrf
                <textarea name="body" required></textarea>
                <button type="submit">Add Comment</button>
            </form>
        @endif
    @endauth
@endsection
