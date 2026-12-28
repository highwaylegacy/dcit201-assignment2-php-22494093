<?php
declare(strict_types=1);

// Name: Osei Bonsu Theophilus
// Student ID: 22494093
// Question 4 - Abstraction (Report Exporters) test program

require_once __DIR__ . '/CsvExporter.php';
require_once __DIR__ . '/MarkdownExporter.php';
require_once __DIR__ . '/saveReport.php';

$rows = [
    ['StudentID' => '22494093', 'Name' => 'Osei Bonsu Theophilus', 'Score' => 92],
    ['StudentID' => '22494101', 'Name' => 'Ama Mensah',            'Score' => 85],
    ['StudentID' => '22494102', 'Name' => 'Kofi Owusu',            'Score' => 78],
];

$csv = new CsvExporter('DCIT 201 Lab Scores', '2026-12-27');
$md  = new MarkdownExporter('DCIT 201 Lab Scores', '2026-12-27');

echo "=== CSV Export ===\n";
echo $csv->export($rows) . "\n";

echo "=== Markdown Export ===\n";
echo $md->export($rows) . "\n";

$csvPath = saveReport($csv, $rows, 'lab_scores');
$mdPath  = saveReport($md, $rows, 'lab_scores');

echo "Saved CSV to     : {$csvPath}\n";
echo "Saved Markdown to: {$mdPath}\n";

echo "\n=== Abstract class instantiation check ===\n";
try {
    new ReportExporter('Test', '2026-12-27');
} catch (Error $e) {
    echo "Caught: " . $e->getMessage() . "\n";
}
