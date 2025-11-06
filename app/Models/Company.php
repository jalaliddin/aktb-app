<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;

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
     public function simcards(): HasManyThrough
    {
        return $this->hasManyThrough(
            Simcard::class,
            Employee::class,
            'position_id', // employees jadvalidagi foreign key (position_id)
            'employee_id', // simcards jadvalidagi foreign key (employee_id)
            'id', // companies jadvalidagi local key
            'id'  // employees jadvalidagi local key
        );
    }

    /**
     * Accessor: Jami SIM cardlar soni
     */
    public function getSimcardsCountAttribute(): int
    {
        return $this->simcards()->count();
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
