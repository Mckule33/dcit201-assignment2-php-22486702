<?php
declare(strict_types=1);

/*
 Name: Mawulawoe Kodjo Kulekpo
 Student ID: 22486702
 Question: 4 - Abstraction Test
*/

require_once 'Exportable.php';
require_once 'Timestampable.php';
require_once 'ReportExporter.php';
require_once 'CsvExporter.php';
require_once 'MarkdownExporter.php';
require_once 'functions.php';

$rows = [
    ["Student" => "Ama", "Course" => "DCIT 201", "Score" => 85],
    ["Student" => "Kojo", "Course" => "MATH 223", "Score" => 72],
    ["Student" => "Akosua", "Course" => "DCIT 203", "Score" => 91]
];

$date = date("Y-m-d");

$csv = new CsvExporter("Student Lab Scores", $date);
$markdown = new MarkdownExporter("Student Lab Scores", $date);

echo "CSV REPORT\n";
echo "----------\n";
echo $csv->export($rows) . "\n\n";

echo "MARKDOWN REPORT\n";
echo "---------------\n";
echo $markdown->export($rows) . "\n\n";

// Save both reports
echo "SAVING REPORTS\n";
echo "--------------\n";

echo "CSV saved to: " . saveReport($csv, $rows, "student-scores") . "\n";
echo "Markdown saved to: " . saveReport($markdown, $rows, "student-scores") . "\n";

// Test abstract class instantiation
echo "\nABSTRACT CLASS TEST\n";

try {
    $report = new ReportExporter("Test Report", $date);
} catch (Error $e) {
    echo "Cannot instantiate ReportExporter: " . $e->getMessage() . "\n";
}
