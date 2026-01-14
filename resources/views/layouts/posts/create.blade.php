@extends('layouts.app')

@section('content')
    <h3>Create Post</h3>
    <form method="POST" action="{{ route('posts.store') }}">
        @csrf
        <div class="form-group">
            <label>Title</label>
            <input name="title" class="form-control" required>
        </div>
        <div class="form-group">
            <label>Body</label>
            <textarea name="body" class="form-control" rows="5" required></textarea>
        </div>
        <button class="btn btn-success">Post</button>
    </form>
@endsection
