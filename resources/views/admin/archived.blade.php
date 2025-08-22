@extends('layouts.app')
@section('content')
    <h1>Archived Posts</h1>
    @foreach($archived as $post)
        <div>
            <h2>{{ $post->title }}</h2>
            <form action="{{ route('posts.restore', $post->id) }}" method="POST">
                @csrf
                <button type="submit">Restore</button>
            </form>
            <form action="{{ route('posts.forceDestroy', $post->id) }}" method="POST">
                @csrf @method('DELETE')
                <button type="submit">Permanent Delete</button>
            </form>
        </div>
    @endforeach
@endsection
