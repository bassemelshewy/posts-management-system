@extends('layouts.app')

@section('title', 'Edit Post: ' . $post->title)

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <div class="d-flex justify-content-between align-items-center">
                        <h4>Edit Post</h4>
                        <div>
                            <a href="{{ route('posts.show', $post) }}" class="btn btn-info btn-sm me-2">
                                <i class="fas fa-eye"></i> View Post
                            </a>
                            <a href="{{ route('posts.index') }}" class="btn btn-secondary btn-sm">
                                <i class="fas fa-arrow-left"></i> Back to Posts
                            </a>
                        </div>
                    </div>
                </div>

                <div class="card-body">
                    @if(session('error'))
                        <div class="alert alert-danger alert-dismissible fade show">
                            {{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    <form action="{{ route('posts.update', $post) }}" method="POST" class="needs-validation" novalidate>
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label for="title" class="form-label">Title <span class="text-danger">*</span></label>
                            <input type="text"
                                   class="form-control @error('title') is-invalid @enderror"
                                   id="title"
                                   name="title"
                                   value="{{ old('title', $post->title) }}"
                                   required>
                            @error('title')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div class="valid-feedback">Looks good!</div>
                        </div>

                        <div class="mb-3">
                            <label for="description" class="form-label">Description <span class="text-danger">*</span></label>
                            <textarea class="form-control @error('description') is-invalid @enderror"
                                      id="description"
                                      name="description"
                                      rows="6"
                                      maxlength="2048"
                                      required>{{ old('description', $post->description) }}</textarea>
                            <div class="form-text">
                                Maximum 2048 characters (2KB). Current: <span id="char-count">{{ strlen(old('description', $post->description)) }}</span> characters.
                            </div>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div class="valid-feedback">Looks good!</div>
                        </div>

                        <div class="mb-3">
                            <label for="contact_phone" class="form-label">Contact Phone Number <span class="text-danger">*</span></label>
                            <input type="tel"
                                   class="form-control @error('contact_phone') is-invalid @enderror"
                                   id="contact_phone"
                                   name="contact_phone"
                                   value="{{ old('contact_phone', $post->contact_phone) }}"
                                   required>
                            @error('contact_phone')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div class="valid-feedback">Looks good!</div>
                        </div>

                        <!-- Post Information -->
                        <div class="card mb-3 bg-light">
                            <div class="card-body">
                                <h6 class="card-title">Post Information</h6>
                                <div class="row">
                                    <div class="col-md-6">
                                        <p class="card-text">
                                            <small class="text-muted">
                                                <strong>Created:</strong> {{ $post->created_at->format('M j, Y \a\t g:i A') }}
                                            </small>
                                        </p>
                                    </div>
                                    <div class="col-md-6">
                                        <p class="card-text">
                                            <small class="text-muted">
                                                <strong>Last Updated:</strong> {{ $post->updated_at->format('M j, Y \a\t g:i A') }}
                                            </small>
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <a href="{{ route('posts.show', $post) }}" class="btn btn-secondary me-md-2">
                                <i class="fas fa-times"></i> Cancel
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Update Post
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Danger Zone -->
            <div class="card mt-4 border-danger">
                <div class="card-header bg-danger text-white">
                    <h5 class="mb-0">
                        <i class="fas fa-exclamation-triangle"></i> Danger Zone
                    </h5>
                </div>
                <div class="card-body">
                    <p class="text-muted">
                        Once you delete this post, there is no going back. Please be certain.
                    </p>
                    <form action="{{ route('posts.destroy', $post) }}" method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-outline-danger"
                                onclick="return confirm('Are you absolutely sure you want to delete this post? This action cannot be undone.')">
                            <i class="fas fa-trash"></i> Delete This Post
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const descriptionTextarea = document.getElementById('description');
    const charCount = document.getElementById('char-count');

    function updateCharCount() {
        const currentLength = descriptionTextarea.value.length;
        charCount.textContent = currentLength;

        // Change color based on usage
        if (currentLength > 1800) {
            charCount.className = 'text-danger fw-bold';
        } else if (currentLength > 1500) {
            charCount.className = 'text-warning fw-bold';
        } else {
            charCount.className = 'text-muted';
        }

        // Update progress bar if you want to add one
        const percentage = (currentLength / 2048) * 100;
        // You can add a progress bar here if needed
    }

    descriptionTextarea.addEventListener('input', updateCharCount);
    updateCharCount(); // Initial count

    // Add unsaved changes warning
    let formChanged = false;
    const form = document.querySelector('form');
    const formElements = form.querySelectorAll('input, textarea, select');

    formElements.forEach(element => {
        element.addEventListener('change', function() {
            formChanged = true;
        });
    });

    window.addEventListener('beforeunload', function(e) {
        if (formChanged) {
            e.preventDefault();
            e.returnValue = '';
        }
    });

    form.addEventListener('submit', function() {
        formChanged = false;
    });
});
</script>
@endpush
@endsection
