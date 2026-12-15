<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Car extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'brand',
        'model',
        'year',
        'plate',
        'color',
        'mileage',
        'daily_rate',
        'description',
        'photo',
        'status',
    ];



    protected function casts(): array
    {
        return [
            'year' => 'integer',
            'mileage' => 'integer',
            'daily_rate' => 'decimal:2',
        ];
    }

    // O relacionamento hasMany significa que um veículo pode ter vários registros de aluguel.
    public function rentals(): HasMany
    {
        return $this->hasMany(Rental::class);
    }
}
