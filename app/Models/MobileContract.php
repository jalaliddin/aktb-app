<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MobileContract extends Model
{
        protected $fillable = [
        'name',
        'contract_date',
        'contract_number',
    ];

    protected $casts = [
        'contract_date' => 'date',
    ];

    public function mobileOperators(): HasMany
    {
        return $this->hasMany(MobileOperator::class);
    }

    public function tariffs(): HasMany
    {
        return $this->hasMany(Tariff::class, 'contract_id');
    }

    public function tariffServices(): HasMany
    {
        return $this->hasMany(TariffService::class, 'contract_id');
    }
}
