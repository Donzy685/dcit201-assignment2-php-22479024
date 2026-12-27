<?php
// Name: Matthew Bondzie | Student ID: 22479024 | Question 4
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
        $dashes = array_fill(0, count($columns), '---');

        return '# ' . $this->title . PHP_EOL . PHP_EOL
            . $this->tableLine($columns) . PHP_EOL
            . $this->tableLine($dashes);
    }

    protected function formatRow(array $row): string
    {
        return $this->tableLine(array_values($row));
    }

    protected function formatFooter(int $count): string
    {
        // Leave a blank line, or Markdown would treat this line as another table row
        return PHP_EOL . '_' . parent::formatFooter($count) . '_';
    }

    private function tableLine(array $cells): string
    {
        $escaped = [];
        foreach ($cells as $cell) {
            $escaped[] = str_replace('|', '\|', (string) $cell);
        }

        return '| ' . implode(' | ', $escaped) . ' |';
    }
}
