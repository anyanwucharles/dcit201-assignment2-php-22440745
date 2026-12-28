<?php
// Name: Anyanwu Charles Chisom | Student ID: 22440745 | Question 4

declare(strict_types=1);

require_once __DIR__ . '/Exportable.php';
require_once __DIR__ . '/Timestampable.php';

abstract class ReportExporter implements Exportable
{
    use Timestampable;

    public function __construct(
        protected readonly string $title,
        protected readonly string $date
    ) {}

    /** @param array<int, string> $columns */
    abstract protected function formatHeader(array $columns): string;

    /** @param array<string, string|int|float> $row */
    abstract protected function formatRow(array $row): string;

    protected function formatFooter(int $count): string
    {
        $timestamp = $this->stamp($this->date);
        return "Total records: {$count} | {$timestamp}";
    }

    final public function export(array $rows): string
    {
        if ($rows === []) {
            $header = $this->formatHeader([]);
            $footer = $this->formatFooter(0);
            return $header . "\n" . $footer . "\n";
        }

        $columns = array_map('strval', array_keys($rows[0]));
        $lines = [$this->formatHeader($columns)];

        foreach ($rows as $row) {
            $lines[] = $this->formatRow($row);
        }

        $lines[] = $this->formatFooter(count($rows));

        return implode("\n", $lines) . "\n";
    }
}