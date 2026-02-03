<?php

namespace App\Services;

use App\Models\User;

class PaymentService
{
    public function charge(User $user, $amount)
    {
        // Placeholder for Stripe Logic
        // In a real app, this would interact with Stripe API
        // return $user->charge($amount * 100, $user->defaultPaymentMethod()->id);

        return (object) ['id' => 'ch_fake_charge_id_123', 'status' => 'succeeded'];
    }
}
