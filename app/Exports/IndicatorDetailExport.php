<?php

namespace App\Exports;

use App\Models\Indicator;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithTitle;

class IndicatorDetailExport implements FromCollection, WithHeadings, WithTitle
{
    public function __construct(protected int $indicatorId)
    {
    }

    public function collection()
    {
        $indicator = Indicator::with(['dataPoints' => fn($q) => $q->approved()->orderBy('year'), 'dataPoints.organization', 'dataPoints.municipality'])->findOrFail($this->indicatorId);

        return $indicator->dataPoints->map(fn($dp) => [
            'year' => $dp->year,
            'value' => $dp->value,
            'unit' => $dp->unit ?? $indicator->unit,
            'organization' => $dp->organization->name ?? 'N/A',
            'municipality' => $dp->municipality->name ?? 'National',
            'progress' => $dp->progress_score ? round($dp->progress_score, 2) . '%' : 'N/A',
            'notes' => $dp->notes,
        ]);
    }

    public function headings(): array
    {
        return ['Year', 'Value', 'Unit', 'Organization', 'Municipality', 'Progress to Target', 'Notes'];
    }

    public function title(): string
    {
        return 'Indicator Data';
    }
}
