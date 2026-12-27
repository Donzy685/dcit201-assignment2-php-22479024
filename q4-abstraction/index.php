<?php
// Name: Matthew Bondzie | Student ID: 22479024 | Question 4
declare(strict_types=1);

require_once __DIR__ . '/CsvExporter.php';
require_once __DIR__ . '/MarkdownExporter.php';
require_once __DIR__ . '/saveReport.php';

$scores = [
    ['id' => '10345678', 'name' => 'Adjoa Frempong', 'lab' => 'Lab 3', 'score' => 18],
    ['id' => '10345679', 'name' => 'Selorm Agbenyega', 'lab' => 'Lab 3', 'score' => 15.5],
    ['id' => '10345680', 'name' => 'Opoku, Kofi', 'lab' => 'Lab 3', 'score' => 20],
    ['id' => '10345681', 'name' => 'Maame "Esi" Quaye', 'lab' => 'Lab 3', 'score' => 11],
];

$title = 'DCIT 201 Lab 3 Scores';
$date = '2026-12-27';
$csv = new CsvExporter($title, $date);
$md = new MarkdownExporter($title, $date);

echo "===== CSV (.{$csv->getFileExtension()}) =====\n";
echo $csv->export($scores);
echo "\n===== Markdown (.{$md->getFileExtension()}) =====\n";
echo $md->export($scores);

echo "\n===== Saved files =====\n";
echo saveReport($csv, $scores, 'lab3_scores') . "\n";
echo saveReport($md, $scores, 'lab3_scores') . "\n";

echo "\n===== These must fail =====\n";
try {
    $nope = new ReportExporter($title, $date);
} catch (Error $e) {
    echo 'Instantiating ReportExporter: ' . $e->getMessage() . "\n";
}
try {
    $md->export([]);
} catch (InvalidArgumentException $e) {
    echo 'Empty rows: ' . $e->getMessage() . "\n";
}
try {
    $csv->export([['a' => 1, 'b' => 2], ['a' => 3, 'c' => 4]]);
} catch (InvalidArgumentException $e) {
    echo 'Mismatched columns: ' . $e->getMessage() . "\n";
}
try {
    saveReport($csv, $scores, 'bad/name');
} catch (InvalidArgumentException $e) {
    echo 'Bad file name: ' . $e->getMessage() . "\n";
}
