<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Builder;

use App\Traits\LogsActivity;

class DataPoint extends Model
{
    use HasFactory, SoftDeletes, LogsActivity;

    protected $fillable = [
        'indicator_id',
        'municipality_id',
        'organization_id',
        'import_batch_id',
        'year',
        'value',
        'unit',
        'notes',
        'source_document',
        'approval_status',
        'submitted_by',
        'submitted_at',
        'reviewed_by',
        'reviewed_at',
        'rejection_reason',
    ];

    protected $appends = [
        'formatted_value',
        'performance_color',
        'progress_score',
    ];

    protected $casts = [
        'year' => 'integer',
        'value' => 'decimal:2',
        'submitted_at' => 'datetime',
        'reviewed_at' => 'datetime',
    ];

    /**
     * Get the indicator this data point belongs to
     */
    public function indicator(): BelongsTo
    {
        return $this->belongsTo(Indicator::class);
    }

    /**
     * Get the municipality this data point belongs to
     */
    public function municipality(): BelongsTo
    {
        return $this->belongsTo(Municipality::class);
    }

    /**
     * Get the organization that submitted this data point
     */
    public function organization(): BelongsTo
    {
        return $this->belongsTo(Organization::class);
    }

    /**
     * Get the user who submitted this data point
     */
    public function submitter(): BelongsTo
    {
        return $this->belongsTo(User::class, 'submitted_by');
    }

    /**
     * Get the user who reviewed this data point
     */
    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    /**
     * Get the CSV import batch this data point came from, if any
     */
    public function importBatch(): BelongsTo
    {
        return $this->belongsTo(ImportBatch::class);
    }

    /**
     * Scope to filter by year range
     */
    public function scopeByYearRange(Builder $query, int $startYear, int $endYear): Builder
    {
        return $query->whereBetween('year', [$startYear, $endYear]);
    }

    /**
     * Scope to filter by year
     */
    public function scopeByYear(Builder $query, int $year): Builder
    {
        return $query->where('year', $year);
    }

    /**
     * Scope to get latest data points
     */
    public function scopeLatest(Builder $query): Builder
    {
        return $query->orderBy('year', 'desc');
    }

    /**
     * Scope to only approved data points
     */
    public function scopeApproved(Builder $query): Builder
    {
        return $query->where('approval_status', 'approved');
    }

    /**
     * Scope to pending approval data points
     */
    public function scopePendingApproval(Builder $query): Builder
    {
        return $query->where('approval_status', 'submitted');
    }

    /**
     * Get formatted value with unit
     */
    public function getFormattedValueAttribute(): string
    {
        $unit = $this->unit ?? $this->indicator->unit ?? '';
        return number_format((float) $this->value, 2) . ($unit ? ' ' . $unit : '');
    }

    /**
     * Get progress score for this specific data point relative to indicator target
     */
    public function getProgressScoreAttribute(): ?float
    {
        $indicator = $this->indicator;

        if (!$indicator) {
            return null;
        }

        $target = (float) $indicator->target_value;

        if ($target === 0.0) {
            return null;
        }

        return round(($this->value / $target) * 100, 2);
    }

    /**
     * Get hex color based on performance score
     */
    public function getPerformanceColorAttribute(): string
    {

        $score = $this->progress_score;

        if ($score === null) {
            return '#F3F4F6'; // Default Gray-100 for no data
        }

        if ($score >= 85)
            return '#28a745';    // SDG Achieved (Green)
        if ($score >= 65)
            return '#ffc107';    // Challenges Remain (Yellow)
        if ($score >= 50)
            return '#fd7e14';    // Significant Challenges (Orange)

        return '#dc3545';        // Major Challenges (Red)
    }
}
