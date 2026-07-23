<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

use App\Traits\HasSlug;
use App\Traits\LogsActivity;

class Sdg extends Model
{
    use HasFactory, HasSlug, LogsActivity;

    protected $fillable = [
        'number',
        'title',
        'slug',
        'description',
        'icon_url',
        'color_code',
    ];

    protected $casts = [
        'number' => 'integer',
    ];

    /**
     * Use the slug for route model binding (public routes).
     */
    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    /**
     * Get all indicators for this SDG
     */
    public function indicators(): HasMany
    {
        return $this->hasMany(Indicator::class);
    }

    /**
     * Get the count of indicators by status
     */
    public function getIndicatorStatusCountsAttribute(): array
    {
        return $this->indicators()
            ->selectRaw('status_id, count(*) as count')
            ->groupBy('status_id')
            ->pluck('count', 'status_id')
            ->toArray();
    }

    /**
     * Get composite score (average of indicator progress)
     */
    public function getCompositeScoreAttribute(): float
    {
        $indicators = $this->indicators;
        if ($indicators->isEmpty()) {
            return 0.0;
        }

        $scores = $indicators->map(fn($i) => $i->progress_to_target)->filter(fn($s) => $s !== null);

        if ($scores->isEmpty()) {
            return 0.0;
        }

        return round($scores->average(), 2);
    }

    /**
     * Get performance classification label
     */
    public function getPerformanceLabelAttribute(): string
    {
        $score = $this->composite_score;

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
        $score = $this->composite_score;

        if ($score >= 85)
            return 'bg-sdg-achieved';
        if ($score >= 65)
            return 'bg-sdg-challenges';
        if ($score >= 50)
            return 'bg-sdg-significant';
        return 'bg-sdg-major';
    }


    /**
     * Get composite score for a specific year
     */
    public function getScoreByYear(int $year): float
    {
        $indicators = $this->indicators()->with([
            'dataPoints' => function ($q) use ($year) {
                $q->approved()->where('year', $year);
            }
        ])->get();

        if ($indicators->isEmpty()) {
            return 0.0;
        }

        $scores = $indicators->map(function ($indicator) use ($year) {
            $dataPoint = $indicator->dataPoints->where('year', $year)->first();
            if (!$dataPoint || !$indicator->target_value || $indicator->target_value == 0) {
                return null;
            }
            return ($dataPoint->value / $indicator->target_value) * 100;
        })->filter(fn($s) => $s !== null);

        if ($scores->isEmpty()) {
            return 0.0;
        }

        return round($scores->average(), 2);
    }

    /**
     * The most recent year with any approved data, used as the default
     * reporting year everywhere below instead of a year that would need
     * updating by hand every time a new reporting cycle starts.
     */
    public static function latestApprovedYear(): int
    {
        return DataPoint::approved()->max('year') ?? (int) date('Y');
    }

    /**
     * Get trend data for chart visualization (last 3 years with data)
     */
    public function getTrendData(): array
    {
        $latestYear = self::latestApprovedYear();
        $years = [$latestYear - 2, $latestYear - 1, $latestYear];
        $data = [];

        foreach ($years as $year) {
            $score = $this->getScoreByYear($year);
            $data[] = [
                'year' => $year,
                'score' => $score,
                'label' => $this->getPerformanceLabelForScore($score),
                'color' => $this->getPerformanceColorForScore($score),
            ];
        }

        return $data;
    }

    /**
     * Get municipality rankings for this SDG
     */
    public function getMunicipalityRankings(?int $year = null): array
    {
        $year ??= self::latestApprovedYear();
        $municipalities = \App\Models\Municipality::all();
        $rankings = [];

        foreach ($municipalities as $municipality) {
            $score = $this->getMunicipalityScore($municipality->id, $year);
            $prevScore = $this->getMunicipalityScore($municipality->id, $year - 1);

            $rankings[] = [
                'municipality_id' => $municipality->id,
                'municipality_name' => $municipality->name,
                'municipality_code' => $municipality->code,
                'score_current' => $score,
                'score_previous' => $prevScore,
                'change' => $score - $prevScore,
                'performance_label' => $this->getPerformanceLabelForScore($score),
                'performance_color' => $this->getPerformanceColorForScore($score),
            ];
        }

        // Sort by current score descending
        usort($rankings, fn($a, $b) => $b['score_current'] <=> $a['score_current']);

        // Add rank
        foreach ($rankings as $index => &$ranking) {
            $ranking['rank'] = $index + 1;
        }

        return $rankings;
    }

    /**
     * Get municipality-specific score for this SDG
     */
    private function getMunicipalityScore(int $municipalityId, int $year): float
    {
        $indicators = $this->indicators()->with([
            'dataPoints' => function ($q) use ($municipalityId, $year) {
                $q->approved()->where('municipality_id', $municipalityId)->where('year', $year);
            }
        ])->get();

        if ($indicators->isEmpty()) {
            return 0.0;
        }

        $scores = $indicators->map(function ($indicator) {
            $dataPoint = $indicator->dataPoints->first();
            if (!$dataPoint || !$indicator->target_value || $indicator->target_value == 0) {
                return null;
            }
            return ($dataPoint->value / $indicator->target_value) * 100;
        })->filter(fn($s) => $s !== null);

        if ($scores->isEmpty()) {
            return 0.0;
        }

        return round($scores->average(), 2);
    }

    /**
     * Get performance label for a given score
     */
    private function getPerformanceLabelForScore(float $score): string
    {
        if ($score >= 85)
            return __('SDG Achieved');
        if ($score >= 65)
            return __('Challenges Remain');
        if ($score >= 50)
            return __('Significant Challenges');
        return __('Major Challenges');
    }

    /**
     * Get performance color for a given score
     */
    private function getPerformanceColorForScore(float $score): string
    {
        if ($score >= 85)
            return '#28a745'; // Green
        if ($score >= 65)
            return '#ffc107'; // Yellow
        if ($score >= 50)
            return '#fd7e14'; // Orange
        return '#dc3545';     // Red
    }

    /**
     * Calculate global composite score across all SDGs
     */
    public static function getGlobalCompositeScore(): float
    {
        $sdgs = self::all();
        if ($sdgs->isEmpty())
            return 0.0;

        $scores = $sdgs->map(fn($s) => $s->composite_score);
        return round($scores->average(), 1);
    }

    /**
     * Get global performance classification label
     */
    public static function getGlobalPerformanceLabel(): string
    {
        $score = self::getGlobalCompositeScore();

        if ($score >= 85)
            return __('SDG Achieved');
        if ($score >= 65)
            return __('Challenges Remain');
        if ($score >= 50)
            return __('Significant Challenges');
        return __('Major Challenges');
    }

    /**
     * Get global performance color class
     */
    public static function getGlobalPerformanceColorClass(): string
    {
        $score = self::getGlobalCompositeScore();

        if ($score >= 85)
            return 'bg-emerald-50 text-emerald-600 border-emerald-100';
        if ($score >= 65)
            return 'bg-amber-50 text-amber-600 border-amber-100';
        if ($score >= 50)
            return 'bg-orange-50 text-orange-600 border-orange-100';
        return 'bg-red-50 text-red-600 border-red-100';
    }
}
