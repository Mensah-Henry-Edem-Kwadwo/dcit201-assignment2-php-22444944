<?php declare(strict_types=1);

// Name: Mensah Henry Edem Kwadwo
// Student ID: 22444944
// Question 4: Markdown Exporter

require_once 'ReportExporter.php';

class MarkdownExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string
    {
        $output = "# " . $this->title . "\n\n";

        $output .= "| " . implode(" | ", $columns) . " |\n";
        $output .= "| " . implode(" | ", array_fill(0, count($columns), "---")) . " |\n";

        return $output;
    }

    protected function formatRow(array $row): string
    {
        return "| " . implode(" | ", array_values($row)) . " |\n";
    }

    public function getFileExtension(): string
    {
        return 'md';
    }
}
