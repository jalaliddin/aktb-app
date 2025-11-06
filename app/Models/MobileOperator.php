<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MobileOperator extends Model
{
        protected $fillable = [
        'name',
        'employee_name',
        'contact_number',
        'address',
        'logo',
        'mobile_contract_id',
    ];

    public function mobileContract(): BelongsTo
    {
        return $this->belongsTo(MobileContract::class);
    }

        public function simcards(): HasMany
    {
        return $this->hasMany(Simcard::class, 'mobile_operator_id');
    }

    /**
     * Accessor: Faol SIM cardlar soni
     */
    public function getActiveSimcardsCountAttribute(): int
    {
        return $this->simcards()->where('status', true)->count();
    }

    /**
     * Accessor: Nofaol SIM cardlar soni
     */
    public function getInactiveSimcardsCountAttribute(): int
    {
        return $this->simcards()->where('status', false)->count();
    }
}
