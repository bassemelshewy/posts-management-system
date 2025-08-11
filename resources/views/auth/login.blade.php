@extends('layouts.guest')

@section('title', 'Login')
@section('auth-title', 'Welcome Back')
@section('auth-subtitle', 'Sign in to your account')

@section('content')
    <form method="POST" action="{{ route('login') }}" id="loginForm">
        @csrf

        <!-- Mobile Input -->
        <div class="form-group">
            <label for="mobile_number">Mobile Number</label>
            <div class="input-group">
                <div class="input-group-prepend">
                    <span class="input-group-text">
                        <i class="fas fa-phone"></i>
                    </span>
                </div>
                <input type="text" class="form-control @error('mobile_number') is-invalid @enderror" id="mobile_number"
                    name="mobile_number" value="{{ old('mobile_number') }}" placeholder="Enter your mobile number"
                    autocomplete="tel">
            </div>
            @error('mobile_number')
                <span class="invalid-feedback d-block">{{ $message }}</span>
            @enderror
        </div>

        <!-- Password Input -->
        <div class="form-group">
            <label for="password">Password</label>
            <div class="input-group">
                <div class="input-group-prepend">
                    <span class="input-group-text">
                        <i class="fas fa-lock"></i>
                    </span>
                </div>
                <input type="password" class="form-control @error('password') is-invalid @enderror" id="password"
                    name="password" placeholder="Enter your password" autocomplete="current-password">
                <div class="input-group-append">
                    <span class="input-group-text" style="cursor: pointer;" onclick="togglePassword()">
                        <i class="fas fa-eye" id="passwordToggle"></i>
                    </span>
                </div>
            </div>
            @error('password')
                <span class="invalid-feedback d-block">{{ $message }}</span>
            @enderror
        </div>

        <!-- Remember Me -->
        <div class="form-group">
            <div class="custom-control custom-checkbox">
                <input type="checkbox" class="custom-control-input" id="remember" name="remember"
                    {{ old('remember') ? 'checked' : '' }}>
                <label class="custom-control-label" for="remember">Remember me</label>
            </div>
        </div>

        <div class="form-group">
            <button type="submit" class="btn btn-auth btn-primary btn-block" id="submitBtn">
                <i class="fas fa-sign-in-alt mr-2"></i>
                Sign In
            </button>
        </div>

        <div class="auth-links">
            <div class="mt-2">
                Don't have an account?
                <a href="{{ route('register') }}">
                    <i class="fas fa-user-plus mr-1"></i>
                    Sign up here
                </a>
            </div>
        </div>
    </form>
@endsection

@push('scripts')
    <script>
        $(document).ready(function() {
            // Form validation
            $('#loginForm').on('submit', function(e) {
                var isValid = true;
                var submitBtn = $('#submitBtn');

                $('.is-invalid').removeClass('is-invalid');
                $('.invalid-feedback').remove();

                var mobile = $('#mobile_number').val();
                if (!mobile || mobile.length < 10) {
                    showError('mobile_number', 'Please enter a valid mobile number.');
                    isValid = false;
                }

                var password = $('#password').val();
                if (!password || password.length < 6) {
                    showError('password', 'Password must be at least 6 characters.');
                    isValid = false;
                }

                if (!isValid) {
                    e.preventDefault();
                    submitBtn.html('<i class="fas fa-spinner fa-spin mr-2"></i>Signing In...');
                    submitBtn.prop('disabled', true);

                    $('#mobile_number, #password').on('input', function() {
                        submitBtn.html('<i class="fas fa-sign-in-alt mr-2"></i>Sign In');
                        submitBtn.prop('disabled', false);
                        $('#mobile_number, #password').off('input');
                    });
                } else {
                    submitBtn.html('<i class="fas fa-spinner fa-spin mr-2"></i>Signing In...');
                    submitBtn.prop('disabled', true);
                }
            });

            function showError(field, message) {
                $('#' + field).addClass('is-invalid');
                $('#' + field).closest('.form-group').append('<div class="invalid-feedback">' + message + '</div>');
            }
        });

        // Toggle password visibility
        function togglePassword() {
            var passwordField = document.getElementById('password');
            var passwordToggle = document.getElementById('passwordToggle');

            if (passwordField.type === 'password') {
                passwordField.type = 'text';
                passwordToggle.classList.remove('fa-eye');
                passwordToggle.classList.add('fa-eye-slash');
            } else {
                passwordField.type = 'password';
                passwordToggle.classList.remove('fa-eye-slash');
                passwordToggle.classList.add('fa-eye');
            }
        }
    </script>
@endpush
