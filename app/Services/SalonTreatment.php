<?php

namespace App\Services;

abstract class SalonTreatment
{
    use EarnsLoyaltyPoints;

    protected string $name;
    protected int $durationMinutes;
    protected int $basePrice;

    public function __construct(string $name, int $durationMinutes, int $basePrice)
    {
        $this->setName($name);
        $this->setDurationMinutes($durationMinutes);
        $this->setBasePrice($basePrice);
    }

    abstract public function category(): string;

    public function calculateTotalPrice(bool $isMember = false): int
    {
        return $isMember ? (int) round($this->getBasePrice() * 0.9) : $this->getBasePrice();
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function setName(string $name): void
    {
        $name = trim($name);
        if ($name === '') {
            throw new \InvalidArgumentException('Treatment name cannot be empty.');
        }

        $this->name = $name;
    }

    public function getDurationMinutes(): int
    {
        return $this->durationMinutes;
    }

    public function setDurationMinutes(int $durationMinutes): void
    {
        if ($durationMinutes < 1) {
            throw new \InvalidArgumentException('Treatment duration must be positive.');
        }

        $this->durationMinutes = $durationMinutes;
    }

    public function getBasePrice(): int
    {
        return $this->basePrice;
    }

    public function setBasePrice(int $basePrice): void
    {
        if ($basePrice < 0) {
            throw new \InvalidArgumentException('Treatment price cannot be negative.');
        }

        $this->basePrice = $basePrice;
    }
}