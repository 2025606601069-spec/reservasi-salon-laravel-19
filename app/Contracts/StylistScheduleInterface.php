<?php

namespace App\Contracts;

interface StylistScheduleInterface
{
    public function isSlotAvailable(int $stylistId, string $date, string $timeSlot): bool;

    public function availableSlots(int $stylistId, string $date): array;
}
