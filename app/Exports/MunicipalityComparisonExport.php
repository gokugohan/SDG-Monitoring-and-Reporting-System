<?php

namespace App\Exports;

use App\Models\Municipality;
use App\Models\Sdg;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithTitle;

class MunicipalityComparisonExport implements FromCollection, WithHeadings, WithTitle
{
    public function collection()
    {
        $sdgs = Sdg::orderBy('number')->get();
        $municipalities = Municipality::all();

        return $municipalities->map(function ($muni) use ($sdgs) {
            $row = ['name' => $muni->name, 'code' => $muni->code];
            foreach ($sdgs as $sdg) {
                $rankings = $sdg->getMunicipalityRankings();
                $match = collect($rankings)->firstWhere('municipality_id', $muni->id);
                $row["sdg_{$sdg->number}"] = $match ? round($match['score_current'], 2) : 0;
            }
            return $row;
        });
    }

    public function headings(): array
    {
        $headers = ['Municipality', 'Code'];
        $sdgs = Sdg::orderBy('number')->get();
        foreach ($sdgs as $sdg) {
            $headers[] = "SDG {$sdg->number}";
        }
        return $headers;
    }

    public function title(): string
    {
        return 'Municipality Comparison';
    }
}
