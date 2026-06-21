<?php

namespace App\Http\Controllers\Api\V1\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\OtpService;
use App\Contracts\Repositories\CartRepositoryInterface;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function __construct(
        private OtpService $otpService,
        private CartRepositoryInterface $cartRepository
    ) {
    }

    /**
     * Register a new user with OTP verification.
     */
    public function register(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|size:10|unique:users',
            'email' => 'nullable|email|unique:users',
            'password' => 'required|string|min:8',
            'otp' => 'required|string|size:6',
        ]);

        // Verify registration OTP
        if (!$this->otpService->verify($validated['phone'], $validated['otp'], 'register')) {
            return response()->json([
                'message' => 'Invalid or expired OTP verification code.'
            ], 422);
        }

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'] ?? ($validated['phone'] . '@velora.temp'),
            'phone' => $validated['phone'],
            'password' => Hash::make($validated['password']),
            'phone_verified_at' => now(),
        ]);

        if ($request->session_id) {
            $this->cartRepository->mergeGuestCart($request->session_id, $user->id);
        }

        $token = $user->createToken('velora-auth')->plainTextToken;
        Auth::guard('web')->login($user, true);

        return response()->json([
            'message' => 'Registration successful.',
            'user' => $user,
            'token' => $token,
        ], 201);
    }

    /**
     * Traditional email + password login.
     */
    public function login(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'email' => 'required|string',
            'password' => 'required|string',
        ]);

        // Support logging in via email or phone
        $loginField = filter_var($validated['email'], FILTER_VALIDATE_EMAIL) ? 'email' : 'phone';

        $user = User::where($loginField, $validated['email'])->first();

        if (!$user || !Hash::check($validated['password'], $user->password)) {
            throw ValidationException::withMessages([
                'email' => ['Invalid credentials.'],
            ]);
        }

        $user->tokens()->delete();
        $token = $user->createToken('velora-auth')->plainTextToken;

        if ($request->session_id) {
            $this->cartRepository->mergeGuestCart($request->session_id, $user->id);
        }

        Auth::guard('web')->login($user, true);

        return response()->json([
            'user' => $user,
            'token' => $token
        ]);
    }

    /**
     * Send OTP for login, registration, or forgot password.
     */
    public function sendOtp(Request $request): JsonResponse
    {
        $request->validate([
            'phone' => 'required|string|size:10',
            'action' => 'required|string|in:login,register,forgot_password',
        ]);

        $phone = $request->phone;
        $action = $request->action;

        // Validation based on action
        if ($action === 'forgot_password') {
            $userExists = User::where('phone', $phone)->exists();
            if (!$userExists) {
                return response()->json([
                    'message' => 'No account registered with this phone number.'
                ], 404);
            }
        }

        if ($action === 'register') {
            $userExists = User::where('phone', $phone)->exists();
            if ($userExists) {
                return response()->json([
                    'message' => 'Phone number already registered. Please login instead.'
                ], 422);
            }
        }

        try {
            $this->otpService->send($phone, $action);
            return response()->json([
                'message' => 'OTP sent successfully.'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => $e->getMessage()
            ], 422);
        }
    }

    /**
     * Verify OTP for login or forgot password.
     */
    public function verifyOtp(Request $request): JsonResponse
    {
        $request->validate([
            'phone' => 'required|string|size:10',
            'otp' => 'required|string|size:6',
            'action' => 'required|string|in:login,register,forgot_password',
        ]);

        $phone = $request->phone;
        $otpCode = $request->otp;
        $action = $request->action;

        if (!$this->otpService->verify($phone, $otpCode, $action)) {
            return response()->json([
                'message' => 'Invalid or expired OTP.'
            ], 422);
        }

        if ($action === 'login') {
            // Find or create customer
            $user = User::firstOrCreate(
                ['phone' => $phone],
                [
                    'name' => 'Customer',
                    'email' => $phone . '@velora.temp',
                    'password' => Hash::make(\Illuminate\Support\Str::random(16)),
                ]
            );

            $user->tokens()->delete();
            $token = $user->createToken('velora-auth')->plainTextToken;

            if ($request->session_id) {
                $this->cartRepository->mergeGuestCart($request->session_id, $user->id);
            }

            Auth::guard('web')->login($user, true);

            return response()->json([
                'message' => 'Login successful.',
                'user' => $user,
                'token' => $token,
            ]);
        }

        return response()->json([
            'message' => 'OTP verified successfully.',
            'phone' => $phone,
            'action' => $action
        ]);
    }

    /**
     * Reset password using verified OTP.
     */
    public function resetPassword(Request $request): JsonResponse
    {
        $request->validate([
            'phone' => 'required|string|size:10',
            'otp' => 'required|string|size:6',
            'password' => 'required|string|min:8|confirmed',
        ]);

        if (!$this->otpService->verify($request->phone, $request->otp, 'forgot_password')) {
            return response()->json([
                'message' => 'Invalid or expired OTP code.'
            ], 422);
        }

        $user = User::where('phone', $request->phone)->first();

        if (!$user) {
            return response()->json([
                'message' => 'User not found.'
            ], 404);
        }

        $user->update([
            'password' => Hash::make($request->password)
        ]);

        return response()->json([
            'message' => 'Password reset successfully. Please login.'
        ]);
    }

    public function logout(Request $request): JsonResponse
    {
        if ($request->user() && method_exists($request->user(), 'currentAccessToken') && $request->user()->currentAccessToken()) {
            $request->user()->currentAccessToken()->delete();
        }
        Auth::guard('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return response()->json(['message' => 'Logged out successfully.']);
    }

    public function me(Request $request): JsonResponse
    {
        return response()->json($request->user()->load('addresses'));
    }

    public function updateProfile(Request $request): JsonResponse
    {
        $user = $request->user();
        
        $validated = $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'email' => 'sometimes|required|email|unique:users,email,' . $user->id,
            'phone' => 'sometimes|required|string|size:10|unique:users,phone,' . $user->id,
            'dob' => 'nullable|date',
            'gender' => 'nullable|in:male,female,other',
        ]);

        $user->update($validated);

        return response()->json([
            'message' => 'Profile updated successfully.',
            'user' => $user->fresh()
        ]);
    }
}