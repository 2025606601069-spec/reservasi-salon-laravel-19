<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class HairProduct extends Model
{
    protected $fillable = ['name', 'brand', 'price', 'stock'];

    public function reservations(): HasMany
    {
        return $this->hasMany(Reservation::class);
    }
}
