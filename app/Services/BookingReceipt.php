<?php

namespace App\Services;

use App\Models\Reservation;

class BookingReceipt
{
    public function __construct(
        private Reservation $reservation,
        private int $totalPrice,
        private int $earnedPoints,
        private int $totalPoints
    ) {
    }

    public function reservation(): Reservation
    {
        return $this->reservation;
    }

    public function totalPrice(): int
    {
        return $this->totalPrice;
    }

    public function earnedPoints(): int
    {
        return $this->earnedPoints;
    }

    public function totalPoints(): int
    {
        return $this->totalPoints;
    }

    public function successMessage(): string
    {
        return 'Reservasi berhasil! Total biaya Rp '
            . number_format($this->totalPrice, 0, ',', '.')
            . ". Poin loyalitas bertambah +{$this->earnedPoints} "
            . "(Total poin nomor ini: {$this->totalPoints}).";
    }
}
