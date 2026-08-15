<?php
// FILE: app/Services/ReferralService.php

namespace App\Services;

use App\Models\User;
use App\Models\Referral;
use App\Models\Setting;
use Illuminate\Support\Str;

/**
 * ReferralService
 * ----------------
 * Handles the full referral lifecycle:
 *
 *   1. generateCode()     → Creates a unique referral code for a new user
 *   2. processReferral()  → Called on registration — links referrer to referred
 *   3. completeReferral() → Called after qualifying action — marks complete + applies credit
 *   4. getUserCredit()    → Gets the total referral credit balance for a user
 *
 * REFERRAL FLOW:
 *   User A shares referral code → User B registers with it →
 *   User B completes a qualifying action (first rent payment) →
 *   User A earns a credit (set in platform settings: referral_reward_amount) →
 *   Credit is deducted from User A's next service fee
 *
 * QUALIFYING ACTION:
 *   The qualifying action is completing a first rent payment.
 *   This is triggered from PaymentController after a successful payment.
 */
class ReferralService
{
    /**
     * Generate a unique 8-character referral code for a user.
     * Format: HUT-XXXXXXXX (e.g. HUT-A3K9PZ2M)
     */
    public function generateCode(): string
    {
        do {
            $code = 'HUT-' . strtoupper(Str::random(8));
        } while (User::where('referral_code', $code)->exists());

        return $code;
    }

    /**
     * Process a referral when a new user registers with a referral code.
     * Creates a Referral record linking referrer to referred.
     *
     * @param User   $newUser      — The user who just registered
     * @param string $referralCode — The code they used during registration
     */
    public function processReferral(User $newUser, string $referralCode): void
    {
        /*
        | Find the referrer by their code.
        */
        $referrer = User::where('referral_code', $referralCode)->first();

        if (!$referrer) return;

        /*
        | Don't let users refer themselves.
        */
        if ($referrer->id === $newUser->id) return;

        /*
        | Link the referred_by on the new user's record.
        */
        $newUser->update(['referred_by' => $referrer->id]);

        /*
        | Create the Referral tracking record.
        | Status = 'pending' until the qualifying action is completed.
        */
        Referral::create([
            'referrer_id'    => $referrer->id,
            'referred_id'    => $newUser->id,
            'status'         => 'pending',
            'reward_amount'  => 0, // Set when completed
            'reward_applied' => false,
        ]);
    }

    /**
     * Complete a referral after the referred user completes a qualifying action.
     * Awards the referral credit to the referrer.
     *
     * Called from: PaymentController after first successful rent payment.
     *
     * @param User $referredUser — The user who completed the qualifying action
     */
    public function completeReferral(User $referredUser): void
    {
        /*
        | Find the pending referral for this user.
        */
        $referral = Referral::where('referred_id', $referredUser->id)
            ->where('status', 'pending')
            ->first();

        if (!$referral) return;

        /*
        | Get the reward amount from platform settings.
        | Default ₦500 if not configured.
        */
        $rewardAmount = (float) Setting::get('referral_reward_amount', 500);

        /*
        | Mark the referral as completed and set the reward.
        */
        $referral->update([
            'status'        => 'completed',
            'reward_amount' => $rewardAmount,
            'completed_at'  => now(),
        ]);

        /*
        | Notify the referrer about their earned credit.
        */
        app(NotificationService::class)->send(
            user: $referral->referrer,
            type: 'referral_reward',
            data: [
                'title'         => 'Referral Reward Earned! 🎉',
                'message'       => "You earned ₦" . number_format($rewardAmount, 0) .
                                   " in referral credit. {$referredUser->name} completed their first " .
                                   "payment using your referral code. Your credit will be deducted " .
                                   "from your next service fee.",
                'url'           => route('landlord.dashboard'),
                'icon'          => 'ri-gift-line',
                'email_subject' => 'You Earned a Referral Reward!',
                'cta_text'      => 'View Dashboard',
            ],
        );
    }

    /**
     * Get the total available referral credit for a user.
     * This is the sum of completed, unapplied referral rewards.
     *
     * @param User $user
     * @return float
     */
    public function getUserCredit(User $user): float
    {
        return (float) Referral::where('referrer_id', $user->id)
            ->where('status', 'completed')
            ->where('reward_applied', false)
            ->sum('reward_amount');
    }

    /**
     * Apply referral credit to reduce a service fee.
     * Called when a payment is processed.
     *
     * @param User  $user          — The user whose credit to apply
     * @param float $serviceFee    — The original service fee amount
     * @return float               — The reduced service fee (never below 0)
     */
    public function applyCredit(User $user, float $serviceFee): float
    {
        $credit = $this->getUserCredit($user);

        if ($credit <= 0) return $serviceFee;

        $reduction       = min($credit, $serviceFee);
        $reducedFee      = $serviceFee - $reduction;

        /*
        | Mark referrals as applied (oldest first, up to the reduction amount).
        */
        $remaining = $reduction;
        $referrals = Referral::where('referrer_id', $user->id)
            ->where('status', 'completed')
            ->where('reward_applied', false)
            ->orderBy('completed_at')
            ->get();

        foreach ($referrals as $referral) {
            if ($remaining <= 0) break;

            if ($referral->reward_amount <= $remaining) {
                $remaining -= $referral->reward_amount;
                $referral->update(['reward_applied' => true]);
            } else {
                /*
                | Partial application — split this referral.
                | Mark a portion as applied, keep the rest.
                | For simplicity we mark the whole thing applied
                | and create a new one with the remainder.
                */
                $remainder = $referral->reward_amount - $remaining;
                $referral->update(['reward_applied' => true]);

                Referral::create([
                    'referrer_id'    => $user->id,
                    'referred_id'    => $referral->referred_id,
                    'status'         => 'completed',
                    'reward_amount'  => $remainder,
                    'reward_applied' => false,
                    'completed_at'   => $referral->completed_at,
                ]);

                $remaining = 0;
            }
        }

        return max(0, $reducedFee);
    }
}