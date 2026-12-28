<?php
// Name: Anyanwu Charles Chisom | Student ID: 22440745 | Question 4

declare(strict_types=1);

require_once __DIR__ . '/ReportExporter.php';

class CsvExporter extends ReportExporter
{
    public function getFileExtension(): string
    {
        return 'csv';
    }

    protected function formatHeader(array $columns): string
    {
        $escaped = array_map(fn(string $col): string => $this->escapeCsv((string) $col), $columns);
        return implode(',', $escaped);
    }

    protected function formatRow(array $row): string
    {
        $escaped = array_map(fn(string|int|float $val): string => $this->escapeCsv((string) $val), array_values($row));
        return implode(',', $escaped);
    }

    private function escapeCsv(string $value): string
    {
        if (str_contains($value, ',') || str_contains($value, '"') || str_contains($value, "\n")) {
            return '"' . str_replace('"', '""', $value) . '"';
        }
        return $value;
    }
}