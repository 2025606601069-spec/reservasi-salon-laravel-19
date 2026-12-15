<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Treatment extends Model
{
    protected $fillable = ['name', 'service_type', 'duration_minutes', 'price', 'extra_fee'];

    public function reservations(): HasMany
    {
        return $this->hasMany(Reservation::class);
    }
}
