<?php

namespace App\Http\Controllers;

use Tymon\JWTAuth\Facades\JWTAuth;
use OpenApi\Annotations as OA;

/**
 * @OA\Tag(
 *     name="Referral",
 *     description="Operations related to user referrals"
 */

/**
 * @OA\Get(
 *     path="/api/referrals",
 *     summary="Get user's referral information and referred users",
 *     tags={"Referral"},
 *     security={{"bearerAuth":{}}},
 *     @OA\Response(
 *         response=200,
 *         description="Referral data retrieved successfully",
 *         @OA\JsonContent(
 *             @OA\Property(property="referral_code", type="string", example="ABC123XYZ"),
 *             @OA\Property(
 *                 property="referrals",
 *                 type="array",
 *                 @OA\Items(
 *                     type="object",
 *                     @OA\Property(property="id", type="integer", example=4),
 *                     @OA\Property(property="name", type="string", example="Jane Doe"),
 *                     @OA\Property(property="email", type="string", example="jane@example.com"),
 *                     @OA\Property(property="referral_level", type="integer", example=1)
 *                 )
 *             )
 *         )
 *     ),
 *     @OA\Response(
 *         response=401,
 *         description="Unauthorized",
 *         @OA\JsonContent(
 *             @OA\Property(property="error", type="string", example="Unauthorized")
 *         )
 *     )
 * )
 */
class ReferralController extends Controller
{
    public function index()
    {
        $user = JWTAuth::user();
        if (!$user) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        $referrals = $user->referredUsers()
            ->with('referredUsers') // For level 2 if needed
            ->get();

        return response()->json([
            'referral_code' => $user->referral_code,
            'referrals' => $referrals,
        ]);
    }
}
