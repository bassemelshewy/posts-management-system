<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Http\Requests\Auth\RegisterRequest;
use App\Models\User;
use App\Services\UserService;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    use ApiResponse;
    protected $userService;

    public function __construct(UserService $userService)
    {
        $this->userService = $userService;
    }

    public function register(RegisterRequest $request)
    {

        $user = $this->userService->createUser($request->all());
        $token = Auth::guard('api')->login($user);

        return $this->createdResponse([
            'user' => $user,
            'token' => $token,
        ], 'User registered successfully');
    }

    public function login(LoginRequest $request)
    {
        $credentials = $request->only('mobile_number', 'password');

        if (!$token = Auth::guard('api')->attempt($credentials)) {
            return $this->unauthorizedResponse('Invalid credentials');
        }

        return $this->successResponse([
            'user' => Auth::guard('api')->user(),
            'token' => $token,
        ], 'Login successful');

    }

    public function logout(Request $request)
    {
        Auth::guard('api')->logout();

        return response()->json([
            'message' => 'Logged out successfully'
        ]);
    }
}
