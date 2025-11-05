<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SimcardTariffService extends Model
{
    protected $fillable = [
        'simcard_id',
        'tariff_service_id',
    ];

    public function tariffService(): BelongsTo
    {
        return $this->belongsTo(TariffService::class);
    }

    public function simcard(): BelongsTo
    {
        return $this->belongsTo(Simcard::class, 'simcard_id');
    }
}
