@extends('admin.layouts.app')

@section('title', 'Edit Post')
@section('page-title', 'Edit Post')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Home</a></li>
    <li class="breadcrumb-item"><a href="{{ route('admin.posts.index') }}">Posts</a></li>
    <li class="breadcrumb-item active">Edit</li>
@endsection

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card card-warning">
            <div class="card-header">
                <h3 class="card-title">Edit Post: {{ Str::limit($post->title, 50) }}</h3>
            </div>

            <form action="{{ route('admin.posts.update', $post->id) }}" method="POST" id="postForm">
                @csrf
                @method('PUT')
                <div class="card-body">
                    <div class="form-group">
                        <label for="title">Title <span class="text-danger">*</span></label>
                        <input type="text"
                               class="form-control @error('title') is-invalid @enderror"
                               id="title"
                               name="title"
                               value="{{ old('title', $post->title) }}"
                               placeholder="Enter post title"
                               maxlength="255"
                               required>
                        @error('title')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                        <small class="form-text text-muted">Maximum 255 characters</small>
                    </div>

                    <div class="form-group">
                        <label for="description">Description <span class="text-danger">*</span></label>
                        <textarea class="form-control @error('description') is-invalid @enderror"
                                  id="description"
                                  name="description"
                                  rows="8"
                                  placeholder="Enter post description"
                                  maxlength="2048"
                                  required>{{ old('description', $post->description) }}</textarea>
                        @error('description')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                        <div class="mt-2">
                            <small class="form-text text-muted">
                                Maximum 2KB (2048 characters).
                                <span id="charCount">{{ strlen($post->description) }}</span>/2048 characters used
                            </small>
                            <div class="progress mt-1" style="height: 5px;">
                                <div class="progress-bar" id="charProgress" role="progressbar"
                                     style="width: {{ (strlen($post->description) / 2048) * 100 }}%"></div>
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="contact_phone">Contact Phone Number <span class="text-danger">*</span></label>
                        <input type="text"
                               class="form-control @error('contact_phone') is-invalid @enderror"
                               id="contact_phone"
                               name="contact_phone"
                               value="{{ old('contact_phone', $post->contact_phone) }}"
                               placeholder="Enter contact phone number"
                               required>
                        @error('contact_phone')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    @if(auth()->user()->role === 'admin')
                    <div class="form-group">
                        <label for="user_id">Author</label>
                        <select class="form-control @error('user_id') is-invalid @enderror"
                                id="user_id"
                                name="user_id">
                            <option value="">Select Author</option>
                            @if(isset($users))
                                @foreach($users as $user)
                                    <option value="{{ $user->id }}"
                                            {{ old('user_id', $post->user_id) == $user->id ? 'selected' : '' }}>
                                        {{ $user->username }} ({{ $user->email }})
                                    </option>
                                @endforeach
                            @endif
                        </select>
                        @error('user_id')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>
                    @endif

                    <div class="form-group">
                        <div class="custom-control custom-checkbox">
                            <input type="checkbox"
                                   class="custom-control-input"
                                   id="is_active"
                                   name="is_active"
                                   value="1"
                                   {{ old('is_active', $post->is_active ?? true) ? 'checked' : '' }}>
                            <label class="custom-control-label" for="is_active">Active Post</label>
                        </div>
                    </div>
                </div>

                <div class="card-footer">
                    <button type="submit" class="btn btn-warning">
                        <i class="fas fa-save"></i> Update Post
                    </button>
                    <a href="{{ route('admin.posts.index') }}" class="btn btn-secondary">
                        <i class="fas fa-times"></i> Cancel
                    </a>
                    <a href="{{ route('admin.posts.show', $post->id) }}" class="btn btn-info">
                        <i class="fas fa-eye"></i> View Post
                    </a>
                </div>
            </form>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card card-info">
            <div class="card-header">
                <h3 class="card-title">Post Details</h3>
            </div>
            <div class="card-body">
                <p><strong>Post ID:</strong> {{ $post->id }}</p>
                <p><strong>Author:</strong>
                    @if($post->user)
                        <a href="{{ route('admin.users.show', $post->user->id) }}">{{ $post->user->username }}</a>
                    @else
                        <span class="text-muted">Unknown User</span>
                    @endif
                </p>
                <p><strong>Created:</strong> {{ $post->created_at->format('d M, Y H:i') }}</p>
                <p><strong>Last Updated:</strong> {{ $post->updated_at->format('d M, Y H:i') }}</p>
                <p><strong>Status:</strong>
                    @if($post->is_active ?? true)
                        <span class="badge badge-success">Active</span>
                    @else
                        <span class="badge badge-danger">Inactive</span>
                    @endif
                </p>
            </div>
        </div>

        <div class="card card-warning">
            <div class="card-header">
                <h3 class="card-title">Character Counter</h3>
            </div>
            <div class="card-body">
                <p>Description length: <strong><span id="charCountDisplay">{{ strlen($post->description) }}</span> / 2048</strong></p>
                <div class="progress">
                    <div class="progress-bar bg-info" id="charProgressMain" role="progressbar"
                         style="width: {{ (strlen($post->description) / 2048) * 100 }}%"></div>
                </div>
                <small class="text-muted mt-2 d-block">The bar will turn red when approaching the limit</small>
            </div>
        </div>

        <div class="card card-secondary">
            <div class="card-header">
                <h3 class="card-title">Instructions</h3>
            </div>
            <div class="card-body">
                <p><strong>Status:</strong> Inactive posts won't be visible to regular users.</p>
                <p><strong>Author:</strong> Only admins can change the post author.</p>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    // Initialize character counter
    updateCharacterCount();

    // Character counter for description
    $('#description').on('input', function() {
        updateCharacterCount();
    });

    function updateCharacterCount() {
        var currentLength = $('#description').val().length;
        var maxLength = 2048;
        var percentage = (currentLength / maxLength) * 100;

        $('#charCount').text(currentLength);
        $('#charCountDisplay').text(currentLength);
        $('#charProgress, #charProgressMain').css('width', percentage + '%');

        // Change color based on usage
        if (percentage > 90) {
            $('#charProgress, #charProgressMain').removeClass('bg-info bg-warning').addClass('bg-danger');
        } else if (percentage > 75) {
            $('#charProgress, #charProgressMain').removeClass('bg-info bg-danger').addClass('bg-warning');
        } else {
            $('#charProgress, #charProgressMain').removeClass('bg-warning bg-danger').addClass('bg-info');
        }
    }

    // Form validation
    $('#postForm').on('submit', function(e) {
        var description = $('#description').val();
        if (description.length > 2048) {
            e.preventDefault();
            alert('Description exceeds maximum length of 2048 characters.');
            return false;
        }
    });
});
</script>
@endpush
