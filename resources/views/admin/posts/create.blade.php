@extends('admin.layouts.app')

@section('title', 'Create Post')
@section('page-title', 'Create Post')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Home</a></li>
    <li class="breadcrumb-item"><a href="{{ route('admin.posts.index') }}">Posts</a></li>
    <li class="breadcrumb-item active">Create</li>
@endsection

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card card-primary">
            <div class="card-header">
                <h3 class="card-title">Post Information</h3>
            </div>

            <form action="{{ route('posts.store') }}" method="POST" id="postForm">
                @csrf
                <div class="card-body">
                    <div class="form-group">
                        <label for="title">Title <span class="text-danger">*</span></label>
                        <input type="text"
                                class="form-control @error('title') is-invalid @enderror"
                                id="title"
                                name="title"
                                value="{{ old('title') }}"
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
                                  required>{{ old('description') }}</textarea>
                        @error('description')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                        <div class="mt-2">
                            <small class="form-text text-muted">
                                Maximum 2KB (2048 characters).
                                <span id="charCount">0</span>/2048 characters used
                            </small>
                            <div class="progress mt-1" style="height: 5px;">
                                <div class="progress-bar" id="charProgress" role="progressbar" style="width: 0%"></div>
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="contact_phone">Contact Phone Number <span class="text-danger">*</span></label>
                        <input type="text"
                               class="form-control @error('contact_phone') is-invalid @enderror"
                               id="contact_phone"
                               name="contact_phone"
                               value="{{ old('contact_phone') }}"
                               placeholder="Enter contact phone number"
                               required>
                        @error('contact_phone')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    @if(auth()->user()->role === 'admin')
                    <div class="form-group">
                        <label for="user_id">Author (Optional)</label>
                        <select class="form-control @error('user_id') is-invalid @enderror"
                                id="user_id"
                                name="user_id">
                            <option value="">Select Author (Leave empty for current user)</option>
                            @if(isset($users))
                                @foreach($users as $user)
                                    <option value="{{ $user->id }}" {{ old('user_id') == $user->id ? 'selected' : '' }}>
                                        {{ $user->username }} ({{ $user->email }})
                                    </option>
                                @endforeach
                            @endif
                        </select>
                        @error('user_id')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                        <small class="form-text text-muted">Leave empty to assign to current user</small>
                    </div>
                    @endif
                </div>

                <div class="card-footer">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Create Post
                    </button>
                    <a href="{{ route('admin.posts.index') }}" class="btn btn-secondary">
                        <i class="fas fa-times"></i> Cancel
                    </a>
                </div>
            </form>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card card-info">
            <div class="card-header">
                <h3 class="card-title">Post Guidelines</h3>
            </div>
            <div class="card-body">
                <h6><i class="fas fa-info-circle"></i> Requirements:</h6>
                <ul class="list-unstyled">
                    <li><i class="fas fa-check text-success"></i> Title is required</li>
                    <li><i class="fas fa-check text-success"></i> Description is required (max 2KB)</li>
                    <li><i class="fas fa-check text-success"></i> Contact phone is required</li>
                </ul>

                <h6 class="mt-3"><i class="fas fa-lightbulb"></i> Tips:</h6>
                <ul class="list-unstyled">
                    <li><i class="fas fa-arrow-right text-primary"></i> Use clear, descriptive titles</li>
                    <li><i class="fas fa-arrow-right text-primary"></i> Include all relevant details in description</li>
                    <li><i class="fas fa-arrow-right text-primary"></i> Ensure contact phone is valid</li>
                </ul>
            </div>
        </div>

        <div class="card card-warning">
            <div class="card-header">
                <h3 class="card-title">Character Counter</h3>
            </div>
            <div class="card-body">
                <p>Description length: <strong><span id="charCountDisplay">0</span> / 2048</strong></p>
                <div class="progress">
                    <div class="progress-bar bg-info" id="charProgressMain" role="progressbar" style="width: 0%"></div>
                </div>
                <small class="text-muted mt-2 d-block">The bar will turn red when approaching the limit</small>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    // Character counter for description
    $('#description').on('input', function() {
        var currentLength = $(this).val().length;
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
    });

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
