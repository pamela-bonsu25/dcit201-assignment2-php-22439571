<?php
require_once __DIR__ . '/CsvExporter.php';
require_once __DIR__ . '/MarkdownExporter.php';
function saveReport(Exportable $e, array $rows, string $basename): string {
    $dir = __DIR__ . '/output';
    if (!is_dir($dir)) mkdir($dir, 0777, true);
    $path = $dir . '/' . $basename . '.' . $e->getFileExtension();
    file_put_contents($path, $e->export($rows));
    return $path;
}
$rows = [
    ['Student ID' => '22439571', 'Name' => 'Pamela', 'Course' => 'DCIT 201', 'Score' => 84.5],
    ['Student ID' => '22439572', 'Name' => 'Kwame Boateng', 'Course' => 'DCIT 201', 'Score' => 76.0],
    ['Student ID' => '22439573', 'Name' => 'Ama Serwaa', 'Course' => 'DCIT 201', 'Score' => 91.0],
];
$csv = new CsvExporter('DCIT 201 Lab Scores', '2026-12-28');
$md = new MarkdownExporter('DCIT 201 Lab Scores', '2026-12-28');
echo $csv->export($rows) . "\nSaved: " . saveReport($csv, $rows, 'lab_scores') . "\n\n";
echo $md->export($rows) . "\nSaved: " . saveReport($md, $rows, 'lab_scores') . "\n\n";
try { new ReportExporter('Test', '2026-12-28'); } catch (Error $e) { echo "Abstract caught: {$e->getMessage()}\n"; }

