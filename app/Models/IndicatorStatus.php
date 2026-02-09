<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class IndicatorStatus extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'color_code',
        'description',
    ];

    /**
     * Get all indicators with this status
     */
    public function indicators(): HasMany
    {
        return $this->hasMany(Indicator::class, 'status_id');
    }

    /**
     * Get badge HTML for this status
     */
    public function getBadgeHtmlAttribute(): string
    {
        return sprintf(
            '<span class="px-3 py-1 rounded-full text-xs font-semibold" style="background-color: %s; color: white;">%s</span>',
            $this->color_code,
            $this->name
        );
    }

    /**
     * Get Tailwind color class based on status name
     */
    public function getColorClassAttribute(): string
    {
        return match ($this->name) {
            'Achieved' => 'bg-green-500',
            'On Track' => 'bg-blue-500',
            'Needs Attention' => 'bg-yellow-500',
            'At Risk' => 'bg-red-500',
            default => 'bg-gray-500',
        };
    }
}
