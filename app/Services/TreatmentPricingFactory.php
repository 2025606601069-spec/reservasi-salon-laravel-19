<?php

namespace App\Services;

use App\Models\Treatment;

class TreatmentPricingFactory
{
    public function make(Treatment $treatment): SalonTreatment
    {
        if ($treatment->service_type === 'coloring') {
            return new HaircoloringService(
                $treatment->name,
                (int) $treatment->duration_minutes,
                (int) $treatment->price,
                (int) $treatment->extra_fee
            );
        }

        return new HaircutService(
            $treatment->name,
            (int) $treatment->duration_minutes,
            (int) $treatment->price
        );
    }
}
