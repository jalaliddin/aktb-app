<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TariffService extends Model
{
        protected $fillable = [
        'name',
        'price',
        'contract_id',
    ];

    protected $casts = [
        'price' => 'decimal:2',
    ];

    public function mobileContract(): BelongsTo
    {
        return $this->belongsTo(MobileContract::class, 'contract_id');
    }

    public function simcardTariffServices(): HasMany
    {
        return $this->hasMany(SimcardTariffService::class);
    }
}
