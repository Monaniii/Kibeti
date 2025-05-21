<?php

namespace App\Http\Controllers;

use Tymon\JWTAuth\Facades\JWTAuth;
use App\Services\ReferralService;
use OpenApi\Annotations as OA;

/**
 * @OA\Tag(
 *     name="Report",
 *     description="Operations related to generating user reports"
 * )
 */
class ReportController extends Controller
{
    protected $referralService;

    public function __construct(ReferralService $referralService)
    {
        $this->referralService = $referralService;
    }

    /**
     * @OA\Get(
     *     path="/report/earnings",
     *     summary="Generate user's earnings report by referral levels",
     *     tags={"Report"},
     *     security={{"bearerAuth":{}}},
     *     @OA\Response(
     *         response=200,
     *         description="Earnings report generated successfully",
     *         @OA\JsonContent(
     *             @OA\Property(
     *                 property="report",
     *                 type="object",
     *                 @OA\Property(
     *                     property="levels",
     *                     type="array",
     *                     @OA\Items(
     *                         type="object",
     *                         @OA\Property(property="level", type="integer", example=1),
     *                         @OA\Property(property="percentage", type="number", format="float", example=0.10),
     *                         @OA\Property(
     *                             property="earnings",
     *                             type="number",
     *                             format="float",
     *                             example=30.00
     *                         )
     *                     )
     *                 ),
     *                 @OA\Property(
     *                     property="total_earnings",
     *                     type="number",
     *                     format="float",
     *                     example=51.00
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
    public function generateEarningsReport()
    {
        try {
            $user = JWTAuth::parseToken()->authenticate();
            if (!$user) {
                return response()->json(['error' => 'Unauthorized'], 401);
            }

            $commissionRates = [
                1 => 0.10, // Level 1: 10%
                2 => 0.05, // Level 2: 5%
                3 => 0.02, // Level 3: 2%
            ];

            $report = [
                'levels' => [],
                'total_earnings' => 0.00
            ];

            for ($level = 1; $level <= 3; $level++) {
                $earnings = $user->commissions()
                    ->where('level', $level)
                    ->sum('amount');

                $report['levels'][] = [
                    'level' => $level,
                    'percentage' => $commissionRates[$level],
                    'earnings' => $earnings
                ];

                $report['total_earnings'] += $earnings;
            }

            return response()->json(['report' => $report]);
        } catch (JWTException $e) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }
    }
}