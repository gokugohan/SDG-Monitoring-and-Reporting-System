<?php

namespace App\Http\Controllers;

use App\Models\DataPoint;
use Illuminate\Http\Request;

class ImportTemplateController extends Controller
{
    public function emptyTemplate()
    {
        return response()->streamDownload(function () {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['indicator_code', 'year', 'value', 'unit', 'organization_name', 'municipality_code', 'notes']);
            fputcsv($file, ['1.1.1', '2024', '45.5', '%', 'Ministry of Finance', 'DILI', 'Sample data']);
            fclose($file);
        }, 'import_template.csv', ['Content-Type' => 'text/csv']);
    }

    public function withRecords(Request $request)
    {
        $limit = max(1, min((int) $request->input('count', 50), 5000));
        $municipalityId = $request->input('municipality');

        $query = DataPoint::approved()
            ->with(['indicator', 'organization', 'municipality'])
            ->orderBy('created_at', 'desc');

        if ($municipalityId && $municipalityId !== 'all') {
            $query->where('municipality_id', $municipalityId);
        }

        $dataPoints = $query->limit($limit)->get();

        $suffix = $municipalityId && $municipalityId !== 'all' ? '_mun' . $municipalityId : '';

        return response()->streamDownload(function () use ($dataPoints) {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['indicator_code', 'year', 'value', 'unit', 'organization_name', 'municipality_code', 'notes']);

            foreach ($dataPoints as $dp) {
                fputcsv($file, [
                    $dp->indicator?->code ?? '',
                    $dp->year,
                    $dp->value,
                    $dp->unit ?? $dp->indicator?->unit ?? '',
                    $dp->organization?->name ?? '',
                    $dp->municipality?->code ?? '',
                    $dp->notes ?? '',
                ]);
            }

            fclose($file);
        }, 'data_export_' . $limit . '_records' . $suffix . '.csv', ['Content-Type' => 'text/csv']);
    }
}
