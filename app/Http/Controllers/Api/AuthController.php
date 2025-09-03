<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\EmailVerificationRequest;
use App\Http\Requests\ForgotPasswordRequest;
use App\Http\Requests\ResetPasswordRequest;
use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterRequest;
use App\Services\AuthService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;

class AuthController extends Controller
{
    protected AuthService $authService;

    public function __construct(AuthService $authService)
    {
        $this->authService = $authService;
    }

    /**
     * Register a new user.
     *
     * @param RegisterRequest $request
     * @return JsonResponse
     */
    public function register(RegisterRequest $request): JsonResponse
    {
        $user = $this->authService->register($request->validated());

        return response()->json([
            'message' => 'User registered successfully.',
            'user' => $user,
        ], 201);
    }

    /**
     * Login user and return token.
     *
     * @param LoginRequest $request
     * @return JsonResponse
     */
    public function login(LoginRequest $request): JsonResponse
    {
        // Handle backward compatibility - check if email or login is provided
        $loginField = $request['login'] ?: $request['email'];

        if (!$loginField) {
            return response()->json([
                'message' => 'Username or email is required.',
                'errors' => [
                    'login' => ['Username or email is required.']
                ]
            ], 422);
        }

        $result = $this->authService->login([
            'login' => $loginField,
            'password' => $request['password']
        ]);

        if (!$result) {
            return response()->json([
                'message' => 'Invalid credentials.',
            ], 401);
        }

        return response()->json([
            'message' => 'Login successful.',
            'user' => $result['user'],
            'token' => $result['token'],
        ]);
    }

    /**
     * Logout user.
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function logout(Request $request): JsonResponse
    {
        $this->authService->logout($request->user());

        return response()->json([
            'message' => 'Logged out successfully.',
        ]);
    }

    /**
     * Get authenticated user.
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function user(Request $request): JsonResponse
    {
        return response()->json([
            'user' => $request->user(),
        ]);
    }

    /**
     * Send password reset link.
     *
     * @param ForgotPasswordRequest $request
     * @return JsonResponse
     */
    public function forgotPassword(ForgotPasswordRequest $request): JsonResponse
    {
        $result = $this->authService->sendPasswordResetLink(request('email'));

        if ($result['success']) {
            return response()->json([
                'message' => $result['message'],
            ]);
        }

        return response()->json([
            'message' => $result['message'],
        ], 400);
    }

    /**
     * Reset password using token.
     *
     * @param ResetPasswordRequest $request
     * @return JsonResponse
     */
    public function resetPassword(ResetPasswordRequest $request): JsonResponse
    {
        $result = $this->authService->resetPassword([
            'email' => request('email'),
            'password' => request('password'),
            'password_confirmation' => request('password_confirmation'),
            'token' => request('token')
        ]);

        if ($result['success']) {
            return response()->json([
                'message' => $result['message'],
            ]);
        }

        return response()->json([
            'message' => $result['message'],
        ], 400);
    }

    /**
     * Verify reset token validity.
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function verifyResetToken(Request $request): JsonResponse
    {
        $email = $request->query('email');
        $token = $request->query('token');

        if (!$email || !$token) {
            return response()->json([
                'message' => 'Email and token are required.',
            ], 400);
        }

        $result = $this->authService->verifyResetToken($email, $token);

        if ($result['success']) {
            return response()->json([
                'message' => $result['message'],
                'valid' => true,
            ]);
        }

        return response()->json([
            'message' => $result['message'],
            'valid' => false,
        ], 400);
    }

    /**
     * Verify email address.
     *
     * @param EmailVerificationRequest $request
     * @return JsonResponse
     */
    public function verifyEmail(EmailVerificationRequest $request): JsonResponse
    {
        $verified = $this->authService->verifyEmail(request('id'), request('hash'));

        if ($verified) {
            return response()->json([
                'message' => 'Email verified successfully.',
            ]);
        }

        return response()->json([
            'message' => 'Invalid verification link.',
        ], 422);
    }

    /**
     * Resend email verification link.
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function resendVerificationEmail(Request $request): JsonResponse
    {
        $user = $request->user();

        if (!$user) {
            return response()->json([
                'message' => 'User not authenticated.',
            ], 401);
        }

        $sent = $this->authService->resendEmailVerification($user);

        if ($sent) {
            return response()->json([
                'message' => 'Verification email sent.',
            ]);
        }

        return response()->json([
            'message' => 'Email already verified.',
        ], 422);
    }
}
