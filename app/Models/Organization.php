<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

use App\Traits\LogsActivity;

class Organization extends Model
{
    use HasFactory, SoftDeletes, LogsActivity;

    protected $fillable = [
        'name',
        'type',
        'contact_info',
        'email',
        'phone',
        'website',
    ];

    /**
     * Get all indicators this organization is a data source for
     */
    public function indicators(): BelongsToMany
    {
        return $this->belongsToMany(Indicator::class, 'indicator_data_sources')
            ->withPivot('preferred_source', 'notes')
            ->withTimestamps();
    }

    /**
     * Get all data points submitted by this organization
     */
    public function dataPoints(): HasMany
    {
        return $this->hasMany(DataPoint::class);
    }

    /**
     * Get all users belonging to this organization
     */
    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }
}
