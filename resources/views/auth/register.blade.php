@extends('layouts.guest')

@section('title', 'Register')
@section('auth-title', 'Create Account')
@section('auth-subtitle', 'Join us today')

@section('content')
<form method="POST" action="{{ route('register') }}" id="registerForm">
    @csrf

    <!-- Username Input -->
    <div class="form-group">
        <label for="username">Username <span class="text-danger">*</span></label>
        <div class="input-group">
            <div class="input-group-prepend">
                <span class="input-group-text">
                    <i class="fas fa-user"></i>
                </span>
            </div>
            <input type="text"
                   class="form-control @error('username') is-invalid @enderror"
                   id="username"
                   name="username"
                   value="{{ old('username') }}"
                   placeholder="Choose a username"
                   autocomplete="username"
                   required>
        </div>
        @error('username')
            <span class="invalid-feedback d-block">{{ $message }}</span>
        @enderror
        <small class="form-text text-muted">3-20 characters, letters, numbers, and underscores only</small>
    </div>

    <!-- Email Input -->
    <div class="form-group">
        <label for="email">Email Address <span class="text-danger">*</span></label>
        <div class="input-group">
            <div class="input-group-prepend">
                <span class="input-group-text">
                    <i class="fas fa-envelope"></i>
                </span>
            </div>
            <input type="email"
                   class="form-control @error('email') is-invalid @enderror"
                   id="email"
                   name="email"
                   value="{{ old('email') }}"
                   placeholder="Enter your email"
                   autocomplete="email"
                   required>
        </div>
        @error('email')
            <span class="invalid-feedback d-block">{{ $message }}</span>
        @enderror
    </div>

    <!-- Mobile Number Input -->
    <div class="form-group">
        <label for="mobile_number">Mobile Number <span class="text-danger">*</span></label>
        <div class="input-group">
            <div class="input-group-prepend">
                <span class="input-group-text">
                    <i class="fas fa-phone"></i>
                </span>
            </div>
            <input type="text"
                   class="form-control @error('mobile_number') is-invalid @enderror"
                   id="mobile_number"
                   name="mobile_number"
                   value="{{ old('mobile_number') }}"
                   placeholder="Enter your mobile number"
                   autocomplete="tel"
                   required>
        </div>
        @error('mobile_number')
            <span class="invalid-feedback d-block">{{ $message }}</span>
        @enderror
        <small class="form-text text-muted">Include country code (e.g., +1234567890)</small>
    </div>

    <!-- Password Input -->
    <div class="form-group">
        <label for="password">Password <span class="text-danger">*</span></label>
        <div class="input-group">
            <div class="input-group-prepend">
                <span class="input-group-text">
                    <i class="fas fa-lock"></i>
                </span>
            </div>
            <input type="password"
                   class="form-control @error('password') is-invalid @enderror"
                   id="password"
                   name="password"
                   placeholder="Create a strong password"
                   autocomplete="new-password"
                   required>
            <div class="input-group-append">
                <span class="input-group-text" style="cursor: pointer;" onclick="togglePassword('password', 'passwordToggle')">
                    <i class="fas fa-eye" id="passwordToggle"></i>
                </span>
            </div>
        </div>
        @error('password')
            <span class="invalid-feedback d-block">{{ $message }}</span>
        @enderror

        <!-- Password Strength Indicator -->
        <div class="password-strength">
            <div class="strength-bar">
                <div class="strength-fill" id="strengthFill"></div>
            </div>
            <small class="form-text text-muted">
                <span id="strengthText">Password strength: </span>
                <span id="strengthLevel">Weak</span>
            </small>
        </div>
    </div>

    <!-- Confirm Password Input -->
    <div class="form-group">
        <label for="password_confirmation">Confirm Password <span class="text-danger">*</span></label>
        <div class="input-group">
            <div class="input-group-prepend">
                <span class="input-group-text">
                    <i class="fas fa-lock"></i>
                </span>
            </div>
            <input type="password"
                   class="form-control"
                   id="password_confirmation"
                   name="password_confirmation"
                   placeholder="Confirm your password"
                   autocomplete="new-password"
                   required>
            <div class="input-group-append">
                <span class="input-group-text" style="cursor: pointer;" onclick="togglePassword('password_confirmation', 'confirmToggle')">
                    <i class="fas fa-eye" id="confirmToggle"></i>
                </span>
            </div>
        </div>
        <div id="passwordMatch" class="mt-1"></div>
    </div>

    <!-- Submit Button -->
    <div class="form-group">
        <button type="submit" class="btn btn-auth btn-success btn-block" id="submitBtn">
            <i class="fas fa-user-plus mr-2"></i>
            Create Account
        </button>
    </div>

    <!-- Auth Links -->
    <div class="auth-links">
        Already have an account?
        <a href="{{ route('login') }}">
            <i class="fas fa-sign-in-alt mr-1"></i>
            Sign in here
        </a>
    </div>
</form>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    $('#password').on('input', function() {
        checkPasswordStrength($(this).val());
    });

    $('#password_confirmation').on('input', function() {
        checkPasswordMatch();
    });

    $('#password').on('input', function() {
        checkPasswordMatch();
    });

    $('#username').on('input', function() {
        validateUsername($(this).val());
    });

    $('#mobile_number').on('input', function() {
        formatMobileNumber(this);
    });

    $('#registerForm').on('submit', function(e) {
        if (!validateForm()) {
            e.preventDefault();
            return false;
        }

        $('#submitBtn').html('<i class="fas fa-spinner fa-spin mr-2"></i>Creating Account...');
        $('#submitBtn').prop('disabled', true);
    });
});

function checkPasswordStrength(password) {
    var strength = 0;
    var feedback = '';

    if (password.length >= 8) strength += 1;
    else feedback += 'At least 8 characters. ';

    if (/[a-z]/.test(password)) strength += 1;
    else feedback += 'One lowercase letter. ';

    if (/[A-Z]/.test(password)) strength += 1;
    else feedback += 'One uppercase letter. ';

    if (/\d/.test(password)) strength += 1;
    else feedback += 'One number. ';

    if (/[^A-Za-z0-9]/.test(password)) strength += 1;
    else feedback += 'One special character. ';

    var strengthFill = $('#strengthFill');
    var strengthLevel = $('#strengthLevel');

    switch(strength) {
        case 0:
        case 1:
            strengthFill.css({
                'width': '20%',
                'background': '#dc3545'
            });
            strengthLevel.text('Very Weak').css('color', '#dc3545');
            break;
        case 2:
            strengthFill.css({
                'width': '40%',
                'background': '#fd7e14'
            });
            strengthLevel.text('Weak').css('color', '#fd7e14');
            break;
        case 3:
            strengthFill.css({
                'width': '60%',
                'background': '#ffc107'
            });
            strengthLevel.text('Fair').css('color', '#ffc107');
            break;
        case 4:
            strengthFill.css({
                'width': '80%',
                'background': '#20c997'
            });
            strengthLevel.text('Good').css('color', '#20c997');
            break;
        case 5:
            strengthFill.css({
                'width': '100%',
                'background': '#28a745'
            });
            strengthLevel.text('Strong').css('color', '#28a745');
            break;
    }

    if (feedback && password.length > 0) {
        $('#strengthText').text('Missing: ' + feedback);
    } else if (password.length === 0) {
        $('#strengthText').text('Password strength: ');
    } else {
        $('#strengthText').text('Password strength: ');
    }
}

function checkPasswordMatch() {
    var password = $('#password').val();
    var confirmPassword = $('#password_confirmation').val();
    var matchDiv = $('#passwordMatch');

    if (confirmPassword.length > 0) {
        if (password === confirmPassword) {
            matchDiv.html('<small class="text-success"><i class="fas fa-check"></i> Passwords match</small>');
        } else {
            matchDiv.html('<small class="text-danger"><i class="fas fa-times"></i> Passwords do not match</small>');
        }
    } else {
        matchDiv.html('');
    }
}

function validateUsername(username) {
    var usernameRegex = /^[a-zA-Z0-9_]{3,20}$/;
    var usernameField = $('#username');

    if (username.length > 0 && !usernameRegex.test(username)) {
        usernameField.addClass('is-invalid');
        if (!usernameField.next('.invalid-feedback').length) {
            usernameField.after('<div class="invalid-feedback">Username must be 3-20 characters and contain only letters, numbers, and underscores.</div>');
        }
    } else {
        usernameField.removeClass('is-invalid');
        usernameField.next('.invalid-feedback').remove();
    }
}

function formatMobileNumber(input) {
    var value = input.value.replace(/[^\d+]/g, '');
    input.value = value;
}

function togglePassword(fieldId, toggleId) {
    var passwordField = document.getElementById(fieldId);
    var passwordToggle = document.getElementById(toggleId);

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

function validateForm() {
    var isValid = true;
    var errors = [];

    var username = $('#username').val();
    var usernameRegex = /^[a-zA-Z0-9_]{3,20}$/;
    if (!username || !usernameRegex.test(username)) {
        errors.push('Username must be 3-20 characters and contain only letters, numbers, and underscores.');
        isValid = false;
    }

    var email = $('#email').val();
    var emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (!email || !emailRegex.test(email)) {
        errors.push('Please enter a valid email address.');
        isValid = false;
    }

    var mobile = $('#mobile_number').val();
    if (!mobile || mobile.length < 10) {
        errors.push('Please enter a valid mobile number.');
        isValid = false;
    }

    var password = $('#password').val();
    if (!password || password.length < 8) {
        errors.push('Password must be at least 8 characters long.');
        isValid = false;
    }

    var confirmPassword = $('#password_confirmation').val();
    if (password !== confirmPassword) {
        errors.push('Passwords do not match.');
        isValid = false;
    }

    // Show errors if any
    if (!isValid) {
        var errorHtml = '<div class="alert alert-danger"><ul class="mb-0 pl-3">';
        errors.forEach(function(error) {
            errorHtml += '<li>' + error + '</li>';
        });
        errorHtml += '</ul></div>';

        $('.auth-body').prepend(errorHtml);
        setTimeout(function() {
            $('.alert-danger').fadeOut();
        }, 5000);
    }

    return isValid;
}

</script>

