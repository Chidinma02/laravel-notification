@extends('layouts.app')

@section('content')
    <h3>{{ $post->title }}</h3>
    <p>{{ $post->body }}</p>

    <hr>
    <h5>Comments</h5>
    @foreach($post->comments as $comment)
        <div class="mb-2">
            <strong>{{ $comment->user->name }}</strong>
            <p>{{ $comment->body }}</p>
        </div>
    @endforeach

    <form method="POST" action="{{ route('comments.store') }}">
        @csrf
        <input type="hidden" name="post_id" value="{{ $post->id }}">
        <div class="form-group">
            <textarea name="body" class="form-control" placeholder="Add a comment..." required></textarea>
        </div>
        <button class="btn btn-sm btn-primary">Comment</button>
    </form>
@endsection
