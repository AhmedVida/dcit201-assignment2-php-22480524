<?php
declare(strict_types=1);
// Ahmed Vida | 22480524 | Q4
require __DIR__ . '/Exporters.php';

$rows = [
    ['Student' => 'Abena', 'Score' => 76],
    ['Student' => 'Kojo', 'Score' => 88],
    ['Student' => 'Efua', 'Score' => 69],
];
$reports = [
    new CsvExporter('Lab Results', '2026-12-25'),
    new MarkdownExporter('Lab Results', '2026-12-25'),
];

foreach ($reports as $report) {
    echo strtoupper($report->getFileExtension()) . ' report' . PHP_EOL;
    echo $report->export($rows);
    $path = saveReport($report, $rows, 'lab-results');
    echo 'Saved: output/' . basename($path) . PHP_EOL;
}
try {
    new ReportExporter('Lab Results', '2026-12-25');
} catch (Error $error) {
    echo 'Cannot instantiate the abstract exporter.' . PHP_EOL;
}
