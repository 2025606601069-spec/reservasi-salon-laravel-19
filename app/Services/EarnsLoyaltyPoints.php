<?php

namespace App\Services;

trait EarnsLoyaltyPoints
{
    public function loyaltyPointsEarned(): int
    {
        return max(1, intdiv($this->getBasePrice(), 25000));
    }
}
