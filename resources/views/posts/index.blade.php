@extends('layouts.app')

@section('title', 'All Posts')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4>All Posts</h4>
                    @auth
                        <a href="{{ route('posts.create') }}" class="btn btn-primary">
                            <i class="fas fa-plus"></i> Create New Post
                        </a>
                    @else
                        <div>
                            <a href="{{ route('login') }}" class="btn btn-primary">Login to Create Post</a>
                            <a href="{{ route('register') }}" class="btn btn-secondary">Register</a>
                        </div>
                    @endauth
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

                    @if($posts->count() > 0)
                        <div class="row">
                            @foreach($posts as $post)
                                <div class="col-md-6 col-lg-4 mb-4">
                                    <div class="card h-100">
                                        <div class="card-body">
                                            <h5 class="card-title">{{ $post->title }}</h5>
                                            <p class="card-text">
                                                {{ Str::limit($post->description, 512) }}
                                            </p>
                                            <p class="card-text">
                                                <small class="text-muted">
                                                    By {{ $post->user->username ?? $post->user->name }}
                                                    - {{ $post->created_at->diffForHumans() }}
                                                </small>
                                            </p>
                                            @if(isset($post->contact_phone))
                                                <p class="card-text">
                                                    <small class="text-muted">
                                                        <i class="fas fa-phone"></i> {{ $post->contact_phone }}
                                                    </small>
                                                </p>
                                            @endif
                                        </div>
                                        <div class="card-footer bg-transparent">
                                            <div class="d-flex justify-content-between">
                                                <a href="{{ route('posts.show', $post) }}" class="btn btn-sm btn-outline-primary">
                                                    <i class="fas fa-eye"></i> View Details
                                                </a>

                                                @auth
                                                    @if(auth()->id() === $post->user_id)
                                                        <div class="btn-group">
                                                            <a href="{{ route('posts.edit', $post) }}" class="btn btn-sm btn-outline-warning">
                                                                <i class="fas fa-edit"></i> Edit
                                                            </a>
                                                            <form action="{{ route('posts.destroy', $post) }}" method="POST" class="d-inline">
                                                                @csrf
                                                                @method('DELETE')
                                                                <button type="submit" class="btn btn-sm btn-outline-danger"
                                                                        onclick="return confirm('Are you sure you want to delete this post?')">
                                                                    <i class="fas fa-trash"></i> Delete
                                                                </button>
                                                            </form>
                                                        </div>
                                                    @endif
                                                @else
                                                    <small class="text-muted">
                                                        <a href="{{ route('login') }}">Login</a> to manage posts
                                                    </small>
                                                @endauth
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <!-- Pagination -->
                        <div class="d-flex justify-content-center">
                            {{ $posts->links() }}
                        </div>
                    @else
                        <div class="text-center py-5">
                            <i class="fas fa-file-alt fa-3x text-muted mb-3"></i>
                            <h5>No posts available</h5>
                            <p class="text-muted">Be the first to create a post!</p>
                            @auth
                                <a href="{{ route('posts.create') }}" class="btn btn-primary">Create First Post</a>
                            @else
                                <a href="{{ route('login') }}" class="btn btn-primary">Login to Create Post</a>
                            @endauth
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
