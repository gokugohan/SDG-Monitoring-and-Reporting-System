<?php

namespace App\Exports;

use App\Models\Sdg;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithTitle;

class SdgSummaryExport implements FromCollection, WithHeadings, WithTitle
{
    public function collection()
    {
        return Sdg::with('indicators')->get()->map(fn($sdg) => [
            'number' => $sdg->number,
            'title' => $sdg->title,
            'indicators' => $sdg->indicators->count(),
            'score' => $sdg->composite_score,
            'status' => $sdg->performance_label,
        ]);
    }

    public function headings(): array
    {
        return ['SDG Number', 'Title', 'Indicators', 'Composite Score (%)', 'Performance Status'];
    }

    public function title(): string
    {
        return 'SDG Summary';
    }
}
