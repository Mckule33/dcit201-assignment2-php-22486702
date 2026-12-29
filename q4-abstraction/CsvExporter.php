<?php
declare(strict_types=1);

/*
 Name: Mawulawoe Kodjo Kulekpo
 Student ID: 22486702
 Question: 4 - Abstraction
*/

class CsvExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string
    {
        return implode(",", $columns) . "\n";
    }

    protected function formatRow(array $row): string
    {
        return implode(",", array_values($row)) . "\n";
    }

    public function getFileExtension(): string
    {
        return "csv";
    }
}
