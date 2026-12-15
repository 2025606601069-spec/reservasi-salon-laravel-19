<?php

namespace App\Services;

class ReservationBookingData
{
    private string $customerName;
    private string $customerPhone;
    private string $stylistChoice;
    private int $treatmentId;
    private ?int $hairProductId;
    private string $reservationDate;
    private string $timeSlot;
    private string $membershipTier;

    public function __construct(array $validated, string $membershipTier)
    {
        $this->customerName = $validated['customer_name'];
        $this->customerPhone = $validated['customer_phone'];
        $this->stylistChoice = (string) $validated['stylist_id'];
        $this->treatmentId = (int) $validated['treatment_id'];
        $this->hairProductId = empty($validated['hair_product_id'])
            ? null
            : (int) $validated['hair_product_id'];
        $this->reservationDate = $validated['reservation_date'];
        $this->timeSlot = $validated['time_slot'];
        $this->membershipTier = $membershipTier;
    }

    public function customerName(): string
    {
        return $this->customerName;
    }

    public function customerPhone(): string
    {
        return $this->customerPhone;
    }

    public function stylistChoice(): string
    {
        return $this->stylistChoice;
    }

    public function treatmentId(): int
    {
        return $this->treatmentId;
    }

    public function hairProductId(): ?int
    {
        return $this->hairProductId;
    }

    public function reservationDate(): string
    {
        return $this->reservationDate;
    }

    public function timeSlot(): string
    {
        return $this->timeSlot;
    }

    public function membershipTier(): string
    {
        return $this->membershipTier;
    }

    public function __destruct()
    {
        $this->customerName = '';
        $this->customerPhone = '';
    }
}
