<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Company extends Model
{
    protected $fillable = [
        'name',
    ];

    public function departments(): HasMany
    {
        return $this->hasMany(Department::class);
    }

    public function employees()
    {
        return $this->hasManyThrough(
            Employee::class,
            Department::class,
            'company_id', // Departments jadvalidagi foreign key
            'position_id', // Employees jadvalidagi foreign key
            'id', // Companies jadvalidagi local key
            'id' // Departments jadvalidagi local key
        )->through('position.department');
    }
}
