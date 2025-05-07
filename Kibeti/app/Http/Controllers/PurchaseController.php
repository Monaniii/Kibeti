<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Tymon\JWTAuth\Facades\JWTAuth;
use App\Services\ReferralService;
use OpenApi\Annotations as OA;

/**
 * @OA\Tag(
 *     name="Purchase",
 *     description="Operations related to user purchases and commission distribution"
 */

/**
 * @OA\Post(
 *     path="/api/purchase",
 *     summary="Make a purchase and distribute commissions",
 *     tags={"Purchase"},
 *     security={{"bearerAuth":{}}},
 *     @OA\RequestBody(
 *         required=true,
 *         @OA\JsonContent(
 *             required={"amount"},
 *             @OA\Property(property="amount", type="number", format="float", example=100.00)
 *         )
 *     ),
 *     @OA\Response(
 *         response=200,
 *         description="Purchase successful, commissions distributed",
 *         @OA\JsonContent(
 *             @OA\Property(property="message", type="string", example="Purchase successful, commissions distributed.")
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
class PurchaseController extends Controller
{
    protected $referralService;

    public function __construct(ReferralService $referralService)
    {
        $this->referralService = $referralService;
    }

    public function purchase(Request $request)
    {
        $request->validate([
            'amount' => 'required|numeric|min:0.01',
        ]);

        $user = JWTAuth::user();
        if (!$user) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        $this->referralService->distributeCommissions($user, $request->amount);

        return response()->json([
            'message' => 'Purchase successful, commissions distributed.'
        ]);
    }
}
