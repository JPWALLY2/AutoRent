<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Customer extends Model
{
    protected $fillable = [
        'name',
        'cpf',
        'phone',
        'email',
        'driver_license',
        'zip_code',
        'address',
        'number',
        'complement',
        'neighborhood',
        'city',
        'state',
    ];

    public function rentals(): HasMany
    {
        return $this->hasMany(Rental::class);
    }
}
