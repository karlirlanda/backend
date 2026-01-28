<?php

namespace App\Http\Controllers\Auth;

use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Hash;
use App\Http\Requests\Auth\LoginRequest;
use Symfony\Component\HttpFoundation\Response as HttpResponse;

class AuthenticatedSessionController extends Controller
{
    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request)
    {
        $credentials = $request->validated();

        $user = User::where('email', $credentials['email'])->first();

        if (!$user) {
            return response()->json([
                'message' => 'No user found with the provided email address.'
            ], HttpResponse::HTTP_UNAUTHORIZED);
        }

        if (!Hash::check($credentials['password'], $user->password)) {
            return response()->json([
                'message' => 'The provided password is incorrect.'
            ], HttpResponse::HTTP_UNAUTHORIZED);
        }

        // Revoke all previous tokens
        $user->tokens()->delete();

        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'message' => 'Login successful.',
            'token' => $token,
        ], HttpResponse::HTTP_OK);
    }

    public function user(Request $request)
    {
        $user = $request->user();

        return response()->json([
            'message' => 'Profile fetched successfully.',
            'user' => $user ? $user->only(['name', 'email', 'created_at', 'updated_at']) : null,
        ], HttpResponse::HTTP_OK);
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request)
    {
        $user = $request->user();

        $user->tokens()->delete();

        $user->save();

        return response()->json([
            'message' => 'Logout successful.'
        ], HttpResponse::HTTP_OK);
    }
}