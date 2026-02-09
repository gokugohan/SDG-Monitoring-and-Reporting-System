<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

use App\Traits\LogsActivity;

class Sdg extends Model
{
    use HasFactory, LogsActivity;

    protected $fillable = [
        'number',
        'title',
        'description',
        'icon_url',
        'color_code',
    ];

    protected $casts = [
        'number' => 'integer',
    ];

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

        if ($score >= 100)
            return __('Achiever');
        if ($score >= 65)
            return __('Front Runner');
        if ($score >= 50)
            return __('Performer');
        return __('Aspirant');
    }

    /**
     * Get performance color class
     */
    public function getPerformanceColorClassAttribute(): string
    {
        $score = $this->composite_score;

        if ($score >= 100)
            return 'bg-sdg-achiever';
        if ($score >= 65)
            return 'bg-sdg-frontrunner';
        if ($score >= 50)
            return 'bg-sdg-performer';
        return 'bg-sdg-aspirant';
    }


    /**
     * Get composite score for a specific year
     */
    public function getScoreByYear(int $year): float
    {
        $indicators = $this->indicators()->with([
            'dataPoints' => function ($q) use ($year) {
                $q->where('year', $year);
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
     * Get trend data for chart visualization (last 3 years)
     */
    public function getTrendData(): array
    {
        $years = [2022, 2023, 2024];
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
    public function getMunicipalityRankings(int $year = 2024): array
    {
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
                $q->where('municipality_id', $municipalityId)->where('year', $year);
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
        if ($score >= 100)
            return __('Achiever');
        if ($score >= 65)
            return __('Front Runner');
        if ($score >= 50)
            return __('Performer');
        return __('Aspirant');
    }

    /**
     * Get performance color for a given score
     */
    private function getPerformanceColorForScore(float $score): string
    {
        if ($score >= 100)
            return '#2e3192';
        if ($score >= 65)
            return '#28a745';
        if ($score >= 50)
            return '#ffc107';
        return '#dc3545';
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
}
