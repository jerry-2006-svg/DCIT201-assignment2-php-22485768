<?php

declare(strict_types=1);

require_once __DIR__ . '/exporters.php';

header('Content-Type: text/plain');

$rows = [
    ['Student ID' => '11012345', 'Name' => 'Ama Mensah', 'Score' => 85],
    ['Student ID' => '11023456', 'Name' => 'Kofi Boateng', 'Score' => 72],
    ['Student ID' => '11034567', 'Name' => 'Esi Owusu', 'Score' => 64],
];

$date = date('Y-m-d');

$exporters = [
    new CsvExporter("Lab Scores", $date),
    new MarkdownExporter("Lab Scores", $date),
];

foreach ($exporters as $exporter) {
    echo $exporter->export($rows) . PHP_EOL;
    echo "Saved to " . saveReport($exporter, $rows, "lab-scores") . PHP_EOL . PHP_EOL;
}

try {
    new ReportExporter("Lab Scores", $date);
} catch (Error $e) {
    echo $e->getMessage() . PHP_EOL;
}
