<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Reservation extends Model
{
    public const STATUSES = ['pending', 'confirmed', 'completed', 'cancelled'];

    protected $fillable = [
        'customer_name',
        'customer_phone',
        'stylist_id',
        'treatment_id',
        'hair_product_id',
        'reservation_date',
        'time_slot',
        'is_member',
        'membership_tier',
        'loyalty_points',
        'total_price',
        'status',
    ];

    public function stylist(): BelongsTo
    {
        return $this->belongsTo(Stylist::class);
    }

    public function treatment(): BelongsTo
    {
        return $this->belongsTo(Treatment::class);
    }

    public function hairProduct(): BelongsTo
    {
        return $this->belongsTo(HairProduct::class);
    }
}
