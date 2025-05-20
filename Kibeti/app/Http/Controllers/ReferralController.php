<?php

namespace App\Http\Controllers;

use App\Models\User;
use Tymon\JWTAuth\Facades\JWTAuth;
use OpenApi\Annotations as OA;

/**
 * @OA\Tag(
 *     name="Referral",
 *     description="Operations related to user referrals"
 * )
 */
class ReferralController extends Controller
{
    /**
     * @OA\Get(
     *     path="/referrals",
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
    public function index()
    {
        try {
            $user = JWTAuth::parseToken()->authenticate();
            if (!$user) {
                return response()->json(['error' => 'Unauthorized'], 401);
            }

            $referrals = $user->referredUsers()
                ->with('referredUsers')
                ->get();

            return response()->json([
                'referral_code' => $user->referral_code ?? 'Not generated yet',
                'referrals' => $referrals,
            ]);
        } catch (JWTException $e) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }
    }
}