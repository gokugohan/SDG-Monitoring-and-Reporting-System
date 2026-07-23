<?php

namespace App\Livewire\Public;

use App\Models\Indicator;
use Livewire\Component;

class PublicIndicatorDetail extends Component
{
    public $indicatorId;

    public function mount(Indicator $indicator)
    {
        $this->indicatorId = $indicator->id;
    }

    public function exportData()
    {
        $indicator = Indicator::with([
            'dataPoints' => function ($query) {
                $query->approved()->orderBy('year');
            }
        ])->findOrFail($this->indicatorId);

        $filename = 'indicator_' . $indicator->code . '_data.csv';
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function () use ($indicator) {
            $file = fopen('php://output', 'w');

            // Header row
            fputcsv($file, [__('Year'), __('Value'), __('Unit'), __('Organization'), __('Notes')]);

            // Data rows
            foreach ($indicator->dataPoints as $dataPoint) {
                fputcsv($file, [
                    $dataPoint->year,
                    $dataPoint->value,
                    $dataPoint->unit ?? $indicator->unit,
                    $dataPoint->organization->name ?? __('N/A'),
                    $dataPoint->notes,
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function render()
    {
        $indicator = Indicator::with([
            'sdg',
            'category',
            'status',
            'dataPoints' => function ($query) {
                $query->approved()->with('organization')->orderBy('year');
            },
            'organizations'
        ])->findOrFail($this->indicatorId);

        // Prepare chart data
        $chartData = $indicator->dataPoints->map(function ($dp) {
            return [
                'year' => $dp->year,
                'value' => (float) $dp->value,
            ];
        });

        return view('livewire.public.public-indicator-detail', [
            'indicator' => $indicator,
            'chartData' => $chartData,
        ]);
    }
}
