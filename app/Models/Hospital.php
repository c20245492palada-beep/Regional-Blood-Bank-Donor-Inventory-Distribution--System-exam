<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Hospital extends Model
{
    protected $fillable = [
        'hospital_name',
        'province',
        'visible_to_patients',
        'visible_to_admin',
    ];

    protected function casts(): array
    {
        return [
            'visible_to_patients' => 'boolean',
            'visible_to_admin' => 'boolean',
        ];
    }

    public function hospitalRequests(): HasMany
    {
        return $this->hasMany(HospitalRequest::class);
    }
}
