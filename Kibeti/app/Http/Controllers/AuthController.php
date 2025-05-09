<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Tymon\JWTAuth\Facades\JWTAuth;
use Tymon\JWTAuth\Exceptions\JWTException;

/**
 * @OA\Info(
 *     title="Referral API",
 *     version="1.0.0",
 *     description="API for user signup, login, and referral code management."
 * )
 *
 * @OA\Server(
 *     url="http://localhost:8000/api",
 *     description="Local API Server"
 * )
 */
class AuthController extends Controller
{
    /**
     * @OA\Post(
     *     path="/signup",
     *     summary="Register a new user",
     *     tags={"Auth"},
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"name", "email", "password"},
     *             @OA\Property(property="name", type="string", example="Jane Doe"),
     *             @OA\Property(property="email", type="string", format="email", example="jane@example.com"),
     *             @OA\Property(property="password", type="string", format="password", example="securePass123"),
     *             @OA\Property(property="referral_code", type="string", example="ABC123")
     *         )
     *     ),
     *     @OA\Response(
     *         response=201,
     *         description="User registered successfully",
     *         @OA\JsonContent(
     *             @OA\Property(property="message", type="string"),
     *             @OA\Property(property="token", type="string")
     *         )
     *     ),
     *     @OA\Response(
     *         response=422,
     *         description="Validation failed"
     *     )
     * )
     */
    public function signup(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
            'email' => 'required|email|unique:users',
            'password' => 'required|string|min:6',
            'referral_code' => 'nullable|string|exists:users,referral_code',
        ]);

        // Handle referral logic
        $referrer = null;
        $referralLevel = 1;
        if ($request->referral_code) {
            $referrer = User::where('referral_code', $request->referral_code)->first();
            if ($referrer) {
                $referralLevel = $referrer->referral_level + 1;
            }
        }

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'referred_by' => $referrer ? $referrer->referral_code : null,
            'referral_level' => $referralLevel,
            'wallet_balance' => 0,
        ]);

        $token = JWTAuth::fromUser($user);

        return response()->json([
            'message' => 'User registered successfully',
            'token' => $token
        ], 201);
    }

    /**
     * @OA\Post(
     *     path="/login",
     *     summary="Authenticate a user",
     *     tags={"Auth"},
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"email", "password"},
     *             @OA\Property(property="email", type="string", format="email", example="jane@example.com"),
     *             @OA\Property(property="password", type="string", format="password", example="securePass123")
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Login successful",
     *         @OA\JsonContent(
     *             @OA\Property(property="token", type="string")
     *         )
     *     ),
     *     @OA\Response(
     *         response=401,
     *         description="Invalid credentials"
     *     )
     * )
     */
    public function login(Request $request)
    {
        $credentials = $request->only('email', 'password');

        if (!$token = JWTAuth::attempt($credentials)) {
            return response()->json(['error' => 'Invalid credentials'], 401);
        }

        return response()->json([
            'token' => $token
        ]);
    }

    /**
     * @OA\Post(
     *     path="/generate-referral-code",
     *     summary="Generate referral code for authenticated user",
     *     tags={"Referral"},
     *     security={{"bearerAuth":{}}},
     *     @OA\Response(
     *         response=200,
     *         description="Referral code generated",
     *         @OA\JsonContent(
     *             @OA\Property(property="referral_code", type="string")
     *         )
     *     ),
     *     @OA\Response(response=401, description="Unauthorized")
     * )
     */
    /*public function generateReferralCode(Request $request)
    {
        try {
            $user = JWTAuth::parseToken()->authenticate();

            if (!$user->referral_code) {
                do {
                    $code = strtoupper(bin2hex(random_bytes(4)));
                } while (User::where('referral_code', $code)->exists());

                $user->referral_code = $code;
                $user->save();
            }

            return response()->json([
                'referral_code' => $user->referral_code
            ]);
        } catch (JWTException $e) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }
    } */

    public function generateReferralCode(Request $request)
    {
        // For testing: Use a specific user (e.g., by email) instead of JWT authentication
        $user = User::where('email', 'jane@example.com')->first(); // Replace with a test user's email

        if (!$user) {
            return response()->json(['error' => 'Test user not found'], 404);
        }

        if (!$user->referral_code) {
            do {
                $code = strtoupper(bin2hex(random_bytes(5)));
            } while (User::where('referral_code', $code)->exists());

            $user->referral_code = $code;
            $user->save();
        }

        return response()->json([
            'referral_code' => $user->referral_code
        ]);
    }

    /**
     * @OA\Get(
     *     path="/my-referral-code",
     *     summary="Get current referral code of authenticated user",
     *     tags={"Referral"},
     *     security={{"bearerAuth":{}}},
     *     @OA\Response(
     *         response=200,
     *         description="Referral code retrieved",
     *         @OA\JsonContent(
     *             @OA\Property(property="referral_code", type="string")
     *         )
     *     ),
     *     @OA\Response(response=401, description="Unauthorized")
     * )
     */
    public function getReferralCode(Request $request)
    {
        try {
            $user = JWTAuth::parseToken()->authenticate();

            return response()->json([
                'referral_code' => $user->referral_code ?? 'Not generated yet'
            ]);
        } catch (JWTException $e) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }
    }
}
