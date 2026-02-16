<?php

namespace App\Services;

use App\Models\DataPoint;
use App\Models\Indicator;
use App\Models\Municipality;
use App\Models\Organization;

class DataImportService
{
    public function parseCSV(string $filePath): array
    {
        $rows = [];
        $handle = fopen($filePath, 'r');

        // Skip header row
        $header = fgetcsv($handle);
        if (!$header) {
            fclose($handle);
            return [];
        }

        $header = array_map('trim', array_map('strtolower', $header));
        $rowNumber = 1;

        while (($data = fgetcsv($handle)) !== false) {
            $rowNumber++;
            if (count($data) < 3) continue;

            $row = [];
            foreach ($header as $index => $col) {
                $row[$col] = $data[$index] ?? '';
            }
            $row['_row'] = $rowNumber;
            $rows[] = $row;
        }

        fclose($handle);
        return $rows;
    }

    public function validateRow(array $row): array
    {
        $errors = [];

        $code = trim($row['indicator_code'] ?? '');
        if (empty($code)) {
            $errors[] = 'Indicator code is required.';
        } elseif (!Indicator::where('code', $code)->exists()) {
            $errors[] = "Indicator '{$code}' not found.";
        }

        $year = trim($row['year'] ?? '');
        if (empty($year) || !is_numeric($year) || $year < 1990 || $year > 2050) {
            $errors[] = 'Year must be between 1990-2050.';
        }

        $value = trim($row['value'] ?? '');
        if ($value === '' || !is_numeric($value)) {
            $errors[] = 'Value must be numeric.';
        }

        $orgName = trim($row['organization_name'] ?? '');
        if (!empty($orgName) && !Organization::where('name', $orgName)->exists()) {
            $errors[] = "Organization '{$orgName}' not found.";
        }

        $muniCode = trim($row['municipality_code'] ?? '');
        if (!empty($muniCode) && !Municipality::where('code', $muniCode)->exists()) {
            $errors[] = "Municipality '{$muniCode}' not found.";
        }

        return $errors;
    }

    public function importRow(array $row, int $userId): ?DataPoint
    {
        $indicator = Indicator::where('code', trim($row['indicator_code']))->first();
        if (!$indicator) return null;

        $organization = !empty(trim($row['organization_name'] ?? ''))
            ? Organization::where('name', trim($row['organization_name']))->first()
            : null;

        $municipality = !empty(trim($row['municipality_code'] ?? ''))
            ? Municipality::where('code', trim($row['municipality_code']))->first()
            : null;

        return DataPoint::create([
            'indicator_id' => $indicator->id,
            'organization_id' => $organization?->id,
            'municipality_id' => $municipality?->id,
            'year' => (int) $row['year'],
            'value' => (float) $row['value'],
            'unit' => trim($row['unit'] ?? '') ?: $indicator->unit,
            'notes' => trim($row['notes'] ?? ''),
            'approval_status' => 'approved',
            'submitted_by' => $userId,
            'submitted_at' => now(),
            'reviewed_by' => $userId,
            'reviewed_at' => now(),
        ]);
    }
}
