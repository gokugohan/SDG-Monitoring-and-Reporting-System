<?php

namespace App\Http\Controllers;

use App\Models\Indicator;
use App\Models\Municipality;
use App\Models\Sdg;
use App\Exports\SdgSummaryExport;
use App\Exports\IndicatorDetailExport;
use App\Exports\MunicipalityComparisonExport;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;

class ReportController extends Controller
{
    public function sdgSummaryPdf()
    {
        $sdgs = Sdg::with('indicators')->get()->map(fn($sdg) => [
            'number' => $sdg->number,
            'title' => $sdg->title,
            'score' => $sdg->composite_score,
            'label' => $sdg->performance_label,
            'indicators_count' => $sdg->indicators->count(),
        ]);

        $pdf = Pdf::loadView('reports.pdf.sdg-summary', [
            'sdgs' => $sdgs,
            'globalScore' => Sdg::getGlobalCompositeScore(),
            'date' => now()->format('F j, Y'),
        ]);

        return $pdf->download('sdg_summary_report.pdf');
    }

    public function sdgSummaryExcel()
    {
        return Excel::download(new SdgSummaryExport(), 'sdg_summary_report.xlsx');
    }

    public function indicatorDetailPdf(int $id)
    {
        $indicator = Indicator::with(['sdg', 'category', 'status', 'dataPoints' => fn($q) => $q->approved()->orderBy('year'), 'organizations'])->findOrFail($id);

        $pdf = Pdf::loadView('reports.pdf.indicator-detail', [
            'indicator' => $indicator,
            'date' => now()->format('F j, Y'),
        ]);

        return $pdf->download("indicator_{$indicator->code}_report.pdf");
    }

    public function indicatorDetailExcel(int $id)
    {
        $indicator = Indicator::findOrFail($id);
        return Excel::download(new IndicatorDetailExport($id), "indicator_{$indicator->code}_report.xlsx");
    }

    public function municipalityComparisonPdf()
    {
        $municipalities = Municipality::all();
        $sdgs = Sdg::all();

        $data = $municipalities->map(function ($muni) use ($sdgs) {
            $scores = [];
            foreach ($sdgs as $sdg) {
                $scores[$sdg->number] = $sdg->getMunicipalityRankings()[0]['score_current'] ?? 0;
            }
            return [
                'name' => $muni->name,
                'code' => $muni->code,
                'scores' => $scores,
            ];
        });

        $pdf = Pdf::loadView('reports.pdf.municipality-comparison', [
            'municipalities' => $data,
            'sdgs' => $sdgs,
            'date' => now()->format('F j, Y'),
        ]);

        return $pdf->setPaper('a4', 'landscape')->download('municipality_comparison_report.pdf');
    }

    public function municipalityComparisonExcel()
    {
        return Excel::download(new MunicipalityComparisonExport(), 'municipality_comparison_report.xlsx');
    }
}
