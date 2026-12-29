<?php
// Name: Ingrid Affi Baah | Student ID: 22457182 | Question 4: Abstraction
declare(strict_types=1);

require_once __DIR__ . '/ReportExporter.php';

class MarkdownExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string
    {
        $head = "| " . implode(" | ", $columns) . " |";
        $sep  = "| " . implode(" | ", array_fill(0, count($columns), "---")) . " |";
        return "# {$this->title}\n\n{$head}\n{$sep}";
    }

    protected function formatRow(array $row): string
    {
        return "| " . implode(" | ", array_values($row)) . " |";
    }

    public function getFileExtension(): string
    {
        return 'md';
    }
}