@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <a href="{{ route('home') }}" class="btn btn-secondary mb-3">Back to Posts</a>
            
            <div class="card">
                <div class="card-header">
                    <h2>Add New Post</h2>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('post.store') }}">
                        @csrf
                        <div class="form-group">
                            <label for="title">Post Title</label>
                            <input type="text" class="form-control" id="title" name="title" required>
                        </div>
                        <div class="form-group">
                            <label for="body">Post Content</label>
                            <textarea class="form-control" id="body" name="body" rows="6" required></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary">Publish Post</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
