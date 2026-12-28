<?php
declare(strict_types=1);
// Ahmed Vida | 22480524 | Q1
require __DIR__ . '/StudentRecord.php';

$record = new StudentRecord('22480524', ' Ahmed Vida ');
echo 'Student: ' . $record->getName() . PHP_EOL;
echo 'Starting average: ' . $record->getAverage() . PHP_EOL;

$attempts = [
    ['DCIT 201', 78.0],
    ['MATH 201', 85.0],
    ['STAT 201', 63.0],
    ['PHYS 201', 105.0],
    ['DCIT 201', 90.0],
    ['dcit201', 50.0],
];
foreach ($attempts as [$course, $score]) {
    $added = $record->addScore($course, $score);
    echo $course . ': ' . ($added ? 'added' : 'rejected') . PHP_EOL;
}
echo 'Course count: ' . $record->getCourseCount() . PHP_EOL;
echo 'Average: ' . $record->getAverage() . PHP_EOL;
foreach (['DCIT 201', 'MATH 201', 'STAT 201', 'PHYS 201'] as $course) {
    echo $course . ' grade: ' . $record->getGrade($course) . PHP_EOL;
}

try {
    $record->setName('   ');
} catch (InvalidArgumentException $error) {
    echo 'Name rejected: ' . $error->getMessage() . PHP_EOL;
}
try {
    echo $record->scores;
} catch (Error $error) {
    echo 'Direct score access rejected.' . PHP_EOL;
}
try {
    $record->studentId = '12345678';
} catch (Error $error) {
    echo 'ID change rejected.' . PHP_EOL;
}
try {
    new StudentRecord('123', 'Test');
} catch (InvalidArgumentException $error) {
    echo 'Invalid ID rejected.' . PHP_EOL;
}
