<?php
// Name: Matthew Bondzie | Student ID: 22479024 | Question 4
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
        return $this->line($columns);
    }

    protected function formatRow(array $row): string
    {
        return $this->line(array_values($row));
    }

    private function line(array $values): string
    {
        $parts = [];
        foreach ($values as $value) {
            $text = (string) $value;
            $needsQuotes = str_contains($text, ',') || str_contains($text, '"') || str_contains($text, "\n");
            $parts[] = $needsQuotes ? '"' . str_replace('"', '""', $text) . '"' : $text;
        }

        return implode(',', $parts);
    }
}
