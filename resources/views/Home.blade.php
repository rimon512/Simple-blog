@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1>Blog Posts</h1>
                <a href="{{ route('post.create') }}" class="btn btn-primary">Add New Post</a>
            </div>

            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            @foreach($posts as $post)
                <div class="card mb-4">
                    <div class="card-body">
                        <h5 class="card-title">{{ $post->title }}</h5>
                        <p class="card-text">{{ Str::limit($post->body, 200) }}</p>
                        <div class="d-flex justify-content-between align-items-center">
                            <small class="text-muted">Posted by: {{ $post->user->name }}</small>
                            <a href="{{ route('post.show', $post) }}" class="btn btn-sm btn-outline-primary bgcolor-black">Read Comments</a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>
@endsection
