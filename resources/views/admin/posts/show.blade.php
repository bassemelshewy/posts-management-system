@extends('admin.layouts.app')

@section('title', 'View Post')
@section('page-title', 'Post Details')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Home</a></li>
    <li class="breadcrumb-item"><a href="{{ route('admin.posts.index') }}">Posts</a></li>
    <li class="breadcrumb-item active">{{ Str::limit($post->title, 30) }}</li>
@endsection

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card card-primary">
            <div class="card-header">
                <h3 class="card-title">{{ $post->title }}</h3>
                <div class="card-tools">
                    <a href="{{ route('admin.posts.edit', $post->id) }}" class="btn btn-warning btn-sm">
                        <i class="fas fa-edit"></i> Edit
                    </a>
                </div>
            </div>

            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-md-6">
                        <h6><strong>Post Information</strong></h6>
                        <table class="table table-borderless">
                            <tr>
                                <th width="30%">Post ID:</th>
                                <td>{{ $post->id }}</td>
                            </tr>
                            <tr>
                                <th>Title:</th>
                                <td>{{ $post->title }}</td>
                            </tr>
                            <tr>
                                <th>Contact Phone:</th>
                                <td>
                                    <a href="tel:{{ $post->contact_phone }}" class="text-primary">
                                        <i class="fas fa-phone"></i> {{ $post->contact_phone }}
                                    </a>
                                </td>
                            </tr>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <h6><strong>Author & Timestamps</strong></h6>
                        <table class="table table-borderless">
                            <tr>
                                <th width="30%">Author:</th>
                                <td>
                                    @if($post->user)
                                        <a href="{{ route('admin.users.show', $post->user->id) }}" class="text-primary">
                                            <i class="fas fa-user"></i> {{ $post->user->username }}
                                        </a>
                                        <br>
                                        <small class="text-muted">{{ $post->user->email }}</small>
                                    @else
                                        <span class="text-muted">Unknown User</span>
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <th>Created:</th>
                                <td>{{ $post->created_at->format('d M, Y H:i') }}</td>
                            </tr>
                            <tr>
                                <th>Last Updated:</th>
                                <td>{{ $post->updated_at->format('d M, Y H:i') }}</td>
                            </tr>
                        </table>
                    </div>
                </div>

                <div class="form-group">
                    <label>Description</label>
                    <div class="post-description p-3 bg-light rounded">
                        {!! nl2br(e($post->description)) !!}
                    </div>
                    <div class="mt-2 text-right">
                        <small class="text-muted">
                            {{ strlen($post->description) }}/2048 characters
                        </small>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card card-info">
            <div class="card-header">
                <h3 class="card-title">Quick Actions</h3>
            </div>
            <div class="card-body">
                <a href="{{ route('admin.posts.edit', $post->id) }}" class="btn btn-warning btn-block mb-2">
                    <i class="fas fa-edit"></i> Edit Post
                </a>
                <button type="button" class="btn btn-danger btn-block"
                        onclick="deletePost({{ $post->id }}, '{{ addslashes($post->title) }}')">
                    <i class="fas fa-trash"></i> Delete Post
                </button>
            </div>
        </div>

        <div class="card card-secondary">
            <div class="card-header">
                <h3 class="card-title">Post Statistics</h3>
            </div>
            <div class="card-body">
                <div class="info-box mb-3">
                    <span class="info-box-icon bg-info"><i class="far fa-eye"></i></span>
                    <div class="info-box-content">
                        <span class="info-box-text">Views</span>
                        <span class="info-box-number">{{ $post->views ?? 0 }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Confirm Delete</h5>
                <button type="button" class="close" data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <p>Are you sure you want to delete the post: <strong id="postTitle"></strong>?</p>
                <p class="text-danger">This action cannot be undone.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                <form id="deleteForm" method="POST" style="display: inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">Delete</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function deletePost(postId, title) {
    $('#postTitle').text(title);
    $('#deleteForm').attr('action', '/admin/posts/' + postId);
    $('#deleteModal').modal('show');
}
</script>
@endpush
