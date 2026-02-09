<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Traits\LogsActivity;

class Municipality extends Model
{
    use HasFactory, \Illuminate\Database\Eloquent\SoftDeletes, LogsActivity;

    protected $fillable = [
        'name',
        'code',
        'type',
        'area',
    ];

    /**
     * Get all data points for this municipality
     */
    public function dataPoints(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(DataPoint::class);
    }
}
