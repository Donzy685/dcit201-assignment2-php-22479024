<?php
// Name: Matthew Bondzie | Student ID: 22479024 | Question 1
declare(strict_types=1);

require_once __DIR__ . '/StudentRecord.php';

function tryScore(StudentRecord $record, string $code, float $score): void
{
    $ok = $record->addScore($code, $score);
    echo str_pad("$code -> $score", 30) . ($ok ? 'accepted' : 'rejected') . "\n";
}

$record = new StudentRecord('10345678', '  Adjoa Frempong  ');
echo 'Record for ' . $record->getName() . ', ID ' . $record->studentId . "\n";

echo "\n# Valid scores\n";
tryScore($record, 'DCIT 201', 85.5);
tryScore($record, 'DCIT 203', 73);
tryScore($record, 'UGRC 110', 69.5);
tryScore($record, 'MATH 121', 57);
tryScore($record, 'STAT 111', 48);

echo "\n# Invalid scores\n";
tryScore($record, 'DCIT 205', 100.01);
tryScore($record, 'DCIT 205', -1);
tryScore($record, 'DCIT 203', 90);
tryScore($record, 'DCIT205', 70);
tryScore($record, 'DC 2051', 70);
tryScore($record, 'dcit 205', 70);

echo "\n# Results\n";
echo 'Courses: ' . $record->getCourseCount() . "\n";
echo 'Average: ' . number_format($record->getAverage(), 2) . "\n";
foreach (['DCIT 201', 'DCIT 203', 'UGRC 110', 'MATH 121', 'STAT 111', 'BIOL 101'] as $code) {
    echo "$code: " . $record->getGrade($code) . "\n";
}
echo 'Boundary scores: ';
$edge = new StudentRecord('20000003', 'Edge Cases');
foreach ([['AAAA 100', 100], ['BBBB 100', 80], ['CCCC 100', 79.99], ['DDDD 100', 45], ['EEEE 100', 44.99], ['FFFF 100', 0]] as [$code, $score]) {
    $edge->addScore($code, (float) $score);
    echo $score . '=' . $edge->getGrade($code) . ' ';
}
echo "\n";
echo 'Average of an empty record: ' . number_format((new StudentRecord('20000004', 'Nobody'))->getAverage(), 2) . "\n";

echo "\n# Things that must fail\n";
try {
    $record->setName('');
} catch (InvalidArgumentException $e) {
    echo 'Empty name: ' . $e->getMessage() . "\n";
}
try {
    new StudentRecord('123', 'Short Id');
} catch (InvalidArgumentException $e) {
    echo 'Short ID: ' . $e->getMessage() . "\n";
}
try {
    var_dump($record->scores);
} catch (Error $e) {
    echo 'Reading $scores: ' . $e->getMessage() . "\n";
}
try {
    $record->studentId = '11111111';
} catch (Error $e) {
    echo 'Changing $studentId: ' . $e->getMessage() . "\n";
}
