<?php

namespace App\Services;

use App\Models\User;
use App\Models\Commission;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

class ReferralService
{
    public function generateReferralCode(): string
    {
        do {
            $code = Str::random(8);
        } while (User::where('referral_code', $code)->exists());

        return $code;
    }

    public function validateReferralCode(string $code): ?User
    {
        return User::where('referral_code', $code)->first();
    }

    public function distributeCommissions(User $fromUser, float $purchaseAmount): void
    {
        $commissionRates = [
            1 => 0.10, // Level 1: 10%
            2 => 0.05, // Level 2: 5%
            3 => 0.02, // Level 3: 2%
        ];

        $currentUser = $fromUser;
        $level = 1;

        DB::beginTransaction();

        try {
            while ($currentUser->referred_by && $level <= 3) {
                $referrer = User::where('referral_code', $currentUser->referred_by)->first();
                if (!$referrer) {
                    break;
                }

                $commissionAmount = $purchaseAmount * $commissionRates[$level];
                
                $referrer->increment('wallet_balance', $commissionAmount);

                Commission::create([
                    'user_id' => $referrer->id,
                    'amount' => $commissionAmount,
                    'from_user_id' => $fromUser->id,
                    'level' => $level,
                ]);

                $currentUser = $referrer;
                $level++;
            }

            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }
}