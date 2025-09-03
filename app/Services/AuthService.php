<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Mail;
use App\Mail\SendPasswordResetEmail;
use Laravel\Sanctum\PersonalAccessToken;

class AuthService
{
    /**
     * Register a new user.
     *
     * @param array $data
     * @return User
     */
    public function register(array $data): User
    {
        $user = User::create([
            'username' => $data['username'],
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'] ?? null,
            'role' => $data['role'] ?? 'cashier',
            'password' => Hash::make($data['password']),
        ]);

        return $user;
    }

    /**
     * Authenticate user and create token.
     *
     * @param array $credentials
     * @return array|null
     */
    public function login(array $credentials): ?array
    {
        $loginField = filter_var($credentials['login'], FILTER_VALIDATE_EMAIL) ? 'email' : 'username';

        $authCredentials = [
            $loginField => $credentials['login'],
            'password' => $credentials['password']
        ];

        if (!Auth::attempt($authCredentials)) {
            return null;
        }

        $user = Auth::user();
        $token = $user->createToken('API Token')->plainTextToken;

        return [
            'user' => $user,
            'token' => $token,
        ];
    }

    /**
     * Logout user by revoking token.
     *
     * @param User $user
     * @return bool
     */
    public function logout(User $user): bool
    {
        $user->tokens()->delete();
        return true;
    }

    /**
     * Send password reset link to user's email.
     *
     * @param string $email
     * @return array
     */
    public function sendPasswordResetLink(string $email): array
    {
        $user = User::where('email', $email)->first();

        if (!$user) {
            return [
                'success' => false,
                'message' => 'No account found with this email address.'
            ];
        }

        // Generate reset token
        $token = Str::random(64);

        // Store token in password_resets table
        DB::table('password_reset_tokens')->updateOrInsert(
            ['email' => $email],
            [
                'token' => Hash::make($token),
                'created_at' => now()
            ]
        );

        // Send email (queued)
        try {
            Mail::to($user->email)->queue(new SendPasswordResetEmail($user, $token));

            return [
                'success' => true,
                'message' => 'Password reset link has been sent to your email address.'
            ];
        } catch (\Exception $e) {
            return [
                'success' => false,
                'message' => 'Failed to send password reset email. Please try again.'
            ];
        }
    }

    /**
     * Reset user password using token.
     *
     * @param array $data
     * @return array
     */
    public function resetPassword(array $data): array
    {
        $email = $data['email'];
        $token = $data['token'];
        $password = $data['password'];

        // Find the reset token
        $resetRecord = DB::table('password_reset_tokens')
            ->where('email', $email)
            ->first();

        if (!$resetRecord) {
            return [
                'success' => false,
                'message' => 'Invalid or expired reset token.'
            ];
        }

        // Check if token is valid and not expired (1 hour)
        if (
            !Hash::check($token, $resetRecord->token) ||
            now()->diffInMinutes($resetRecord->created_at) > 60
        ) {
            return [
                'success' => false,
                'message' => 'Invalid or expired reset token.'
            ];
        }

        // Update user password
        $user = User::where('email', $email)->first();
        if (!$user) {
            return [
                'success' => false,
                'message' => 'User not found.'
            ];
        }

        $user->password = Hash::make($password);
        $user->save();

        // Delete the reset token
        DB::table('password_reset_tokens')->where('email', $email)->delete();

        return [
            'success' => true,
            'message' => 'Password has been reset successfully.'
        ];
    }

    /**
     * Verify email verification token.
     *
     * @param int $userId
     * @param string $hash
     * @return bool
     */
    public function verifyEmail(int $userId, string $hash): bool
    {
        $user = User::find($userId);

        if (!$user) {
            return false;
        }

        // Check if hash matches user's email
        if (!hash_equals(sha1($user->getEmailForVerification()), $hash)) {
            return false;
        }

        // Mark email as verified
        if (!$user->hasVerifiedEmail()) {
            $user->markEmailAsVerified();
            return true;
        }

        return false;
    }

    /**
     * Resend email verification link.
     *
     * @param User $user
     * @return bool
     */
    public function resendEmailVerification(User $user): bool
    {
        if ($user->hasVerifiedEmail()) {
            return false;
        }

        $user->sendEmailVerificationNotification();
        return true;
    }

    /**
     * Verify password reset token.
     *
     * @param string $email
     * @param string $token
     * @return array
     */
    public function verifyResetToken(string $email, string $token): array
    {
        $resetRecord = DB::table('password_reset_tokens')
            ->where('email', $email)
            ->first();

        if (!$resetRecord) {
            return [
                'success' => false,
                'message' => 'Invalid reset token.'
            ];
        }

        if (
            !Hash::check($token, $resetRecord->token) ||
            now()->diffInMinutes($resetRecord->created_at) > 60
        ) {
            return [
                'success' => false,
                'message' => 'Token has expired or is invalid.'
            ];
        }

        return [
            'success' => true,
            'message' => 'Token is valid.'
        ];
    }
}
