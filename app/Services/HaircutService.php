<?php

namespace App\Services;

class HaircutService extends SalonTreatment
{
    public function category(): string
    {
        return 'Haircut & Styling';
    }
}