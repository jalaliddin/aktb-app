<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Simcard extends Model
{
    protected $fillable = [
        'number',
        'sim_number',
        'status',
        'description',
        'employee_id',
        'purpose_id',
        'tariff_id',
    ];

    protected $casts = [
        'status' => 'boolean',
    ];

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }

    public function purpose(): BelongsTo
    {
        return $this->belongsTo(Purpose::class);
    }

    public function tariff(): BelongsTo
    {
        return $this->belongsTo(Tariff::class);
    }

    public function simCardTariffServices(): HasMany
    {
        return $this->hasMany(SimcardTariffService::class);
    }

        // Accessor: Faol yoki nofaol holatini matn ko'rinishida
    public function getStatusTextAttribute(): string
    {
        return $this->status ? 'Faol' : 'Nofaol';
    }

    // Accessor: Raqamni formatlangan ko'rinishda
    public function getFormattedNumberAttribute(): string
    {
        return '+998 ' . substr($this->number, 0, 2) . ' ' . 
               substr($this->number, 2, 3) . ' ' . 
               substr($this->number, 5, 2) . ' ' . 
               substr($this->number, 7, 2);
    }
        public function mobileOperator(): BelongsTo
    {
        return $this->belongsTo(MobileOperator::class);
    }
}
