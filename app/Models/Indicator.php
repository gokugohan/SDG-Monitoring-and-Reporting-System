<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Builder;

use App\Traits\HasSlug;
use App\Traits\LogsActivity;

class Indicator extends Model
{
    use HasFactory, SoftDeletes, HasSlug, LogsActivity;

    protected $fillable = [
        'sdg_id',
        'code',
        'title',
        'slug',
        'description',
        'unit',
        'category_id',
        'status_id',
        'status_override',
        'calculated_status_id',
        'target_value',
        'target_year',
    ];

    protected $casts = [
        'target_value' => 'decimal:2',
        'target_year' => 'integer',
        'status_override' => 'boolean',
    ];

    /**
     * Use the slug for route model binding (public routes).
     */
    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    /**
     * Get the SDG this indicator belongs to
     */
    public function sdg(): BelongsTo
    {
        return $this->belongsTo(Sdg::class);
    }

    /**
     * Get the category of this indicator
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(IndicatorCategory::class, 'category_id');
    }

    /**
     * Get the status of this indicator
     */
    public function status(): BelongsTo
    {
        return $this->belongsTo(IndicatorStatus::class, 'status_id');
    }

    /**
     * Get the auto-calculated status
     */
    public function calculatedStatus(): BelongsTo
    {
        return $this->belongsTo(IndicatorStatus::class, 'calculated_status_id');
    }

    /**
     * Get all data points for this indicator
     */
    public function dataPoints(): HasMany
    {
        return $this->hasMany(DataPoint::class);
    }

    /**
     * Get all organizations that are data sources for this indicator
     */
    public function organizations(): BelongsToMany
    {
        return $this->belongsToMany(Organization::class, 'indicator_data_sources')
            ->withPivot('preferred_source', 'notes')
            ->withTimestamps();
    }

    /**
     * Get the latest data point
     */
    public function getLatestDataPointAttribute(): ?DataPoint
    {
        return $this->dataPoints()->approved()->orderBy('year', 'desc')->first();
    }

    /**
     * Get the latest value
     */
    public function getLatestValueAttribute(): ?float
    {
        return $this->latestDataPoint?->value;
    }

    /**
     * Get the latest year
     */
    public function getLatestYearAttribute(): ?int
    {
        return $this->latestDataPoint?->year;
    }

    /**
     * Get progress towards target (percentage)
     */
    public function getProgressToTargetAttribute(): ?float
    {
        if (!$this->target_value || !$this->latestValue || (float) $this->target_value === 0.0) {
            return null;
        }

        return round(($this->latestValue / $this->target_value) * 100, 2);
    }

    /**
     * Get performance classification label
     */
    public function getPerformanceLabelAttribute(): string
    {
        $score = $this->progress_to_target;

        if ($score === null)
            return __('No Data');
        if ($score >= 85)
            return __('SDG Achieved');
        if ($score >= 65)
            return __('Challenges Remain');
        if ($score >= 50)
            return __('Significant Challenges');
        return __('Major Challenges');
    }

    /**
     * Get performance color class
     */
    public function getPerformanceColorClassAttribute(): string
    {
        $score = $this->progress_to_target;

        if ($score === null)
            return 'bg-gray-100 text-gray-400';
        if ($score >= 85)
            return 'bg-sdg-achieved';
        if ($score >= 65)
            return 'bg-sdg-challenges';
        if ($score >= 50)
            return 'bg-sdg-significant';
        return 'bg-sdg-major';
    }

    /**
     * Scope to filter by SDG
     */
    public function scopeBySdg(Builder $query, int $sdgId): Builder
    {
        return $query->where('sdg_id', $sdgId);
    }

    /**
     * Scope to filter by category
     */
    public function scopeByCategory(Builder $query, int $categoryId): Builder
    {
        return $query->where('category_id', $categoryId);
    }

    /**
     * Scope to filter by status
     */
    public function scopeByStatus(Builder $query, int $statusId): Builder
    {
        return $query->where('status_id', $statusId);
    }

    /**
     * Scope to search by code or title
     */
    public function scopeSearch(Builder $query, string $search): Builder
    {
        return $query->where(function ($q) use ($search) {
            $q->where('code', 'like', "%{$search}%")
                ->orWhere('title', 'like', "%{$search}%");
        });
    }
}
