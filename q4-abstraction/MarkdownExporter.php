<?php
declare(strict_types=1);

// Name: Osei Bonsu Theophilus
// Student ID: 22494093
// Question 4 - Abstraction (Report Exporters) : MarkdownExporter

require_once __DIR__ . '/ReportExporter.php';

class MarkdownExporter extends ReportExporter
{
    public function getFileExtension(): string
    {
        return 'md';
    }

    protected function formatHeader(array $columns): string
    {
        $header = '| ' . implode(' | ', $columns) . ' |';
        $separator = '| ' . implode(' | ', array_fill(0, count($columns), '---')) . ' |';
        return "# {$this->title}\n\n{$header}\n{$separator}";
    }

    protected function formatRow(array $row): string
    {
        return '| ' . implode(' | ', array_values($row)) . ' |';
    }
}
