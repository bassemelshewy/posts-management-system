@extends('layouts.app')

@section('title', $post->title)

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card">
                <div class="card-header">
                    <div class="d-flex justify-content-between align-items-center">
                        <h4>{{ $post->title }}</h4>
                        <a href="{{ route('posts.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Back to Posts
                        </a>
                    </div>
                </div>

                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show">
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="alert alert-danger alert-dismissible fade show">
                            {{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    <!-- Post Meta Information -->
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <div class="card bg-light">
                                <div class="card-body">
                                    <h6 class="card-title">
                                        <i class="fas fa-user"></i> Posted By
                                    </h6>
                                    <p class="card-text">{{ $post->user->username ?? $post->user->name }}</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card bg-light">
                                <div class="card-body">
                                    <h6 class="card-title">
                                        <i class="fas fa-calendar"></i> Posted On
                                    </h6>
                                    <p class="card-text">
                                        {{ $post->created_at->format('F j, Y \a\t g:i A') }}
                                        <small class="text-muted">({{ $post->created_at->diffForHumans() }})</small>
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Post Description -->
                    <div class="card mb-4">
                        <div class="card-header">
                            <h5><i class="fas fa-file-alt"></i> Description</h5>
                        </div>
                        <div class="card-body">
                            <p class="card-text" style="white-space: pre-line;">{{ $post->description }}</p>
                        </div>
                    </div>

                    <!-- Contact Information -->
                    @if(isset($post->contact_phone))
                        <div class="card mb-4">
                            <div class="card-header">
                                <h5><i class="fas fa-phone"></i> Contact Information</h5>
                            </div>
                            <div class="card-body">
                                <p class="card-text">
                                    <strong>Phone:</strong>
                                    <a href="tel:{{ $post->contact_phone }}" class="text-primary">
                                        {{ $post->contact_phone }}
                                    </a>
                                </p>
                            </div>
                        </div>
                    @endif

                    <!-- Action Buttons -->
                    <div class="d-flex justify-content-end gap-2">
                        @auth
                            @if(auth()->id() === $post->user_id)
                                <a href="{{ route('posts.edit', $post) }}" class="btn btn-warning">
                                    <i class="fas fa-edit"></i> Edit Post
                                </a>
                                <form action="{{ route('posts.destroy', $post) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger"
                                            onclick="return confirm('Are you sure you want to delete this post?')">
                                        <i class="fas fa-trash"></i> Delete Post
                                    </button>
                                </form>
                            @endif
                        @else
                            <div class="alert alert-info">
                                <i class="fas fa-info-circle"></i>
                                <a href="{{ route('login') }}" class="text-decoration-none">Login</a> to manage your posts or
                                <a href="{{ route('register') }}" class="text-decoration-none">register</a> to create new posts.
                            </div>
                        @endauth
                    </div>
                </div>
            </div>

            <!-- Related Posts or Suggestions -->
            <div class="card mt-4">
                <div class="card-header">
                    <h5><i class="fas fa-list"></i> Navigation</h5>
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-center gap-3">
                        <a href="{{ route('posts.index') }}" class="btn btn-outline-primary">
                            <i class="fas fa-list"></i> View All Posts
                        </a>
                        @auth
                            <a href="{{ route('posts.create') }}" class="btn btn-outline-success">
                                <i class="fas fa-plus"></i> Create New Post
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="btn btn-outline-success">
                                <i class="fas fa-sign-in-alt"></i> Login to Create Post
                            </a>
                        @endauth
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
