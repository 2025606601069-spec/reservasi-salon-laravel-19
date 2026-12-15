<?php

namespace App\Services;

final class ReservationSchedule
{
    public const SLOTS = ['09:00', '10:00', '11:00', '13:00', '14:00', '15:00', '16:00', '17:00', '19:00'];

    public static function slots(): array
    {
        return self::SLOTS;
    }

    public static function contains(string $timeSlot): bool
    {
        return in_array($timeSlot, self::SLOTS, true);
    }
}
