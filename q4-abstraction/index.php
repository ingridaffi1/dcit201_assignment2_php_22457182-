<?php
// Name: Ingrid Affi Baah | Student ID: 22447182| Question 4: Abstraction
declare(strict_types=1);

require_once __DIR__ . '/CsvExporter.php';
require_once __DIR__ . '/MarkdownExporter.php';

function saveReport(Exportable $e, array $rows, string $basename): string
{
    $dir = __DIR__ . '/output';
    if (!is_dir($dir)) {
        mkdir($dir, 0777, true);
    }
    $path = $dir . '/' . $basename . '.' . $e->getFileExtension();
    file_put_contents($path, $e->export($rows));
    return $path;
}

echo "=== Q4: Abstraction ===\n";

$rows = [
    ['Student ID' => '12345678', 'Name' => 'Ama Mensah', 'Lab Score' => 85],
    ['Student ID' => '87654321', 'Name' => 'Kofi Boateng', 'Lab Score' => 72],
    ['Student ID' => '11223344', 'Name' => 'Yaa Asantewaa', 'Lab Score' => 58],
];

$csv = new CsvExporter("DCIT 201 Lab Scores", "2026-11-15");
$md  = new MarkdownExporter("DCIT 201 Lab Scores", "2026-11-15");

echo "--- CSV ---\n" . $csv->export($rows);
echo "--- Markdown ---\n" . $md->export($rows);

echo "Saved: " . saveReport($csv, $rows, "lab_scores") . "\n";
echo "Saved: " . saveReport($md, $rows, "lab_scores") . "\n";

// ReportExporter is abstract and cannot be instantiated
try {
    $x = new ReportExporter("Title", "2026-11-15");
} catch (Error $e) {
    echo "Caught: {$e->getMessage()}\n";
}
