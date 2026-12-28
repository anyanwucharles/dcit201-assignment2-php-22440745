<?php
// Name: Anyanwu Charles Chisom | Student ID: 22440745 | Question 4

declare(strict_types=1);

require_once __DIR__ . '/ReportExporter.php';

class MarkdownExporter extends ReportExporter
{
    public function getFileExtension(): string
    {
        return 'md';
    }

    protected function formatHeader(array $columns): string
    {
        $heading = "# {$this->title}";
        if ($columns === []) {
            return $heading . "\n\n_No records._";
        }

        $headerRow = '| ' . implode(' | ', $columns) . ' |';
        $separator = '| ' . implode(' | ', array_fill(0, count($columns), '---')) . ' |';

        return $heading . "\n\n" . $headerRow . "\n" . $separator;
    }

    protected function formatRow(array $row): string
    {
        $cells = array_map(fn(string|int|float $val): string => (string) $val, array_values($row));
        return '| ' . implode(' | ', $cells) . ' |';
    }

    protected function formatFooter(int $count): string
    {
        return "\n" . parent::formatFooter($count);
    }
}