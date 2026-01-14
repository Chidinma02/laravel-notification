@extends('layouts.app')

@section('content')
    <h2>All Posts</h2>
    <a href="{{ route('posts.create') }}" class="btn btn-primary mb-3">New Post</a>

    @foreach ($posts as $post)
        <div class="card mb-3">
            <div class="card-body">
                <h5>{{ $post->title }}</h5>
                <p>{{ Str::limit($post->body, 100) }}</p>
                <a href="{{ route('posts.show', $post) }}" class="btn btn-sm btn-outline-info">Read More</a>
            </div>
        </div>
    @endforeach

    {{ $posts->links() }}
@endsection
