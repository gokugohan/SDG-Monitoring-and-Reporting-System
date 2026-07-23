<?php

namespace App\Livewire\Admin;

use App\Models\DataPoint;
use App\Models\ImportBatch;
use App\Models\Municipality;
use App\Services\DataImportService;
use Livewire\Component;
use Livewire\WithFileUploads;

class DataImport extends Component
{
    use WithFileUploads;

    public $file;
    public $preview = [];
    public $validationErrors = [];
    public $step = 1; // 1=upload, 2=preview, 3=results
    public $importedCount = 0;
    public $errorCount = 0;
    public $importedDataPointIds = [];
    public $currentBatchId = null;

    // Delete confirmation (for imported records shown in the results step)
    public $showDeleteModal = false;
    public $dataPointToDelete = null;

    // Template download options
    public $showDownloadModal = false;
    public $downloadRecordCount = 50;
    public $downloadMunicipality = 'all';
    public $totalRecords = 0;

    protected $rules = [
        'file' => 'required|file|mimes:csv,txt|max:5120',
    ];

    public function mount()
    {
        $this->totalRecords = DataPoint::approved()->count();
    }

    public function updatedFile()
    {
        $this->validate();

        $service = new DataImportService();
        $rows = $service->parseCSV($this->file->getRealPath());

        $this->preview = [];
        $this->validationErrors = [];

        foreach ($rows as $row) {
            $errors = $service->validateRow($row);
            $rowNum = $row['_row'];
            $this->preview[] = [
                'row' => $rowNum,
                'data' => $row,
                'errors' => $errors,
                'valid' => empty($errors),
            ];
            if (!empty($errors)) {
                $this->validationErrors[$rowNum] = $errors;
            }
        }

        $this->step = 2;
    }

    public function import()
    {
        $service = new DataImportService();
        $this->importedCount = 0;
        $this->errorCount = 0;
        $this->importedDataPointIds = [];

        $batch = ImportBatch::create([
            'user_id' => auth()->id(),
            'filename' => $this->file?->getClientOriginalName(),
        ]);

        foreach ($this->preview as $item) {
            if ($item['valid']) {
                $result = $service->importRow($item['data'], auth()->id(), $batch->id);
                if ($result) {
                    $this->importedCount++;
                    $this->importedDataPointIds[] = $result->id;
                } else {
                    $this->errorCount++;
                }
            } else {
                $this->errorCount++;
            }
        }

        $batch->update([
            'imported_count' => $this->importedCount,
            'error_count' => $this->errorCount,
        ]);

        $this->currentBatchId = $batch->id;
        $this->step = 3;
    }

    public function confirmDelete($dataPointId)
    {
        $this->dataPointToDelete = $dataPointId;
        $this->showDeleteModal = true;
    }

    public function deleteImportedDataPoint()
    {
        if ($this->dataPointToDelete) {
            DataPoint::find($this->dataPointToDelete)?->delete();
            $this->importedDataPointIds = array_values(array_diff($this->importedDataPointIds, [$this->dataPointToDelete]));

            session()->flash('message', 'Data point removed.');
            $this->showDeleteModal = false;
            $this->dataPointToDelete = null;
        }
    }

    public function openDownloadModal()
    {
        $this->totalRecords = DataPoint::approved()->count();
        $this->showDownloadModal = true;
    }

    public function closeDownloadModal()
    {
        $this->showDownloadModal = false;
    }

    public function reset_form()
    {
        $this->reset(['file', 'preview', 'validationErrors', 'step', 'importedCount', 'errorCount', 'importedDataPointIds', 'currentBatchId']);
    }

    public function render()
    {
        $importedRecords = !empty($this->importedDataPointIds)
            ? DataPoint::with(['indicator', 'organization', 'municipality'])
                ->whereIn('id', $this->importedDataPointIds)
                ->orderByDesc('id')
                ->get()
            : collect();

        return view('livewire.admin.data-import', [
            'municipalities' => Municipality::orderBy('name')->get(),
            'importedRecords' => $importedRecords,
        ])->layout('layouts.dashboard');
    }
}
