<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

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
}
