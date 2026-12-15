<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Stylist extends Model
{
    protected $fillable = ['name', 'role', 'specialty', 'is_active'];

    public function reservations(): HasMany
    {
        return $this->hasMany(Reservation::class);
    }
}
