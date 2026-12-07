@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <a href="{{ route('home') }}" class="btn btn-secondary mb-3">Back to Posts</a>
            
            <div class="card mb-4">
                <div class="card-body">
                    <h2 class="card-title">{{ $post->title }}</h2>
                    <p class="card-text">{{ $post->body }}</p>
                    <div class="d-flex justify-content-between align-items-center">
                        <small class="text-muted">Posted by: {{ $post->user->name }}</small>
                        <small class="text-muted">{{ $post->created_at->format('M d, Y') }}</small>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-header">
                    <h3>Comments ({{ $post->comments->count() }})</h3>
                </div>
                <div class="card-body">
                    @auth
                        <form method="POST" action="{{ route('comment.store', $post) }}">
                            @csrf
                            <div class="form-group">
                                <textarea class="form-control" name="body" rows="3" placeholder="Write your comment here..."></textarea>
                            </div>
                            <button type="submit" class="btn btn-primary mt-2">Add Comment</button>
                        </form>
                        <hr>
                    @else
                        <p>Please <a style="color:black;" href="{{ route('login') }}">login</a> to leave a comment.</p>
                    @endauth

                    @foreach($post->comments as $comment)
                        <div class="media mb-3">
                            <div class="media-body">
                                <h6 class="mt-0">{{ $comment->user->name }}</h6>
                                <p>{{ $comment->body }}</p>
                                <small class="text-muted">{{ $comment->created_at->format('M d, Y H:i') }}</small>
                            </div>
                        </div>
                        @if(!$loop->last)
                            <hr>
                        @endif
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
