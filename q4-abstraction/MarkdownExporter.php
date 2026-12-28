<?php
require_once __DIR__ . '/ReportExporter.php';
class MarkdownExporter extends ReportExporter {
    protected function formatHeader(array $columns): string {
        $sep = '| ' . implode(' | ', array_fill(0, count($columns), '---')) . ' |';
        return "# {$this->title}\n\n| " . implode(' | ', $columns) . " |\n" . $sep;
    }
    protected function formatRow(array $row): string { return '| ' . implode(' | ', array_values($row)) . ' |'; }
    public function getFileExtension(): string { return 'md'; }
}

