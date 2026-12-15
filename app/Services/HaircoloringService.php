<?php

namespace App\Services;

class HaircoloringService extends SalonTreatment
{
    protected int $extraDyeFee;

    public function __construct(
        string $name,
        int $durationMinutes,
        int $basePrice,
        int $extraDyeFee = 35000
    ) {
        parent::__construct($name, $durationMinutes, $basePrice);
        $this->setExtraDyeFee($extraDyeFee);
    }

    public function category(): string
    {
        return 'Hair Coloring';
    }

    public function calculateTotalPrice(bool $isMember = false): int
    {
        $total = $this->getBasePrice() + $this->getExtraDyeFee();
        return $isMember ? (int) round($total * 0.9) : $total;
    }

    public function getExtraDyeFee(): int
    {
        return $this->extraDyeFee;
    }

    public function setExtraDyeFee(int $extraDyeFee): void
    {
        if ($extraDyeFee < 0) {
            throw new \InvalidArgumentException('Extra dye fee cannot be negative.');
        }

        $this->extraDyeFee = $extraDyeFee;
    }
}