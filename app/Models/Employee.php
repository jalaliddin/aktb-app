<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Employee extends Model
{
    protected $fillable = [
        'name',
        'position_id',
    ];

    /**
     * Position bilan bog'lanish
     */
    public function position(): BelongsTo
    {
        return $this->belongsTo(Position::class);
    }

    /**
     * Departmentga position orqali bog'lanish
     */
    public function department()
    {
        return $this->hasOneThrough(
            Department::class,
            Position::class,
            'id', // Positions jadvalidagi foreign key
            'id', // Departments jadvalidagi foreign key
            'position_id', // Employees jadvalidagi local key
            'department_id' // Positions jadvalidagi local key
        );
    }

    /**
     * Companyga department orqali bog'lanish
     */
    public function company()
    {
        return $this->hasOneThrough(
            Company::class,
            Position::class,
            'id', // Positions jadvalidagi foreign key
            'id', // Companies jadvalidagi foreign key
            'position_id', // Employees jadvalidagi local key
            'company_id' // Departments jadvalidagi local key (through department)
        )->through('position.department');
    }

    /**
     * Simcards bilan bog'lanish
     */
    public function simcards(): HasMany
    {
        return $this->hasMany(Simcard::class);
    }

    /**
     * Accessor: department nomi
     */
    public function getDepartmentNameAttribute()
    {
        return $this->position->department->name ?? null;
    }

    /**
     * Accessor: company nomi
     */
    public function getCompanyNameAttribute()
    {
        return $this->position->department->company->name ?? null;
    }

    /**
     * Accessor: position nomi
     */
    public function getPositionNameAttribute()
    {
        return $this->position->name ?? null;
    }
        public function getActiveSimcardsCountAttribute(): int
    {
        return $this->simcards()->where('status', true)->count();
    }

    /**
     * Accessor: Nofaol SIM kartalar soni
     */
    public function getInactiveSimcardsCountAttribute(): int
    {
        return $this->simcards()->where('status', false)->count();
    }

    /**
     * Accessor: Jami SIM kartalar soni
     */
    public function getTotalSimcardsCountAttribute(): int
    {
        return $this->simcards()->count();
    }
}
