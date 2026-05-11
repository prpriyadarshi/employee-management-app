<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'email',
        'designation',
        'joining_date',
        'is_active',
    ];

    protected $casts = [
        'joining_date' => 'date',
        'is_active' => 'boolean',
    ];

    protected $appends = [
        'years_of_service',
        'is_highlighted',
    ];

    public function getYearsOfServiceAttribute()
    {
        return Carbon::parse($this->joining_date)
            ->diffInYears(now());
    }

    public function getIsHighlightedAttribute()
    {
        return $this->years_of_service > 5 && $this->is_active;
    }
}
