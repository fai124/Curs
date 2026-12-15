<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ConstructionObject extends Model
{
    protected $fillable = [
        'name',
        'code',
        'address',
        'description',
        'customer_name',
        'contract_number',
        'start_date',
        'planned_end_date',
        'actual_end_date',
        'status',
        'brigade_id',
        'budget',
    ];

    public function brigade(): BelongsTo
    {
        return $this->belongsTo(Brigade::class);
    }

    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'planned_end_date' => 'date',
            'actual_end_date' => 'date',
            'budget' => 'decimal:2',
        ];
    }
}
