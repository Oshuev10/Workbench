<?php
declare(strict_types=1);

require __DIR__ . '/vendor/autoload.php';

use App\Group;
use App\Printer;
use App\Student;

$ivan = new Student('Иван', 'Петров');
foreach ([5, 4, 5, 5] as $g) {
    $ivan->addGrade($g);
}

$anna = new Student('Анна', 'Сидорова');
foreach ([4, 4, 3, 5] as $g) {
    $anna->addGrade($g);
}

$oleg = new Student('Олег', 'Кузнецов');
foreach ([3, 4, 4, 3] as $g) {
    $oleg->addGrade($g);
}

$group = new Group('ИС-21');
$group->addStudent($ivan);
$group->addStudent($anna);
$group->addStudent($oleg);

echo "=== Студенты ===" . PHP_EOL;
foreach ($group->students as $student) {
    Printer::printStudentInfo($student);
}

echo PHP_EOL . "=== Группа ===" . PHP_EOL;
Printer::printGroupInfo($group);

echo PHP_EOL . "=== Лучший студент ===" . PHP_EOL;
$best = $group->getBestStudent();
if ($best !== null) {
    Printer::printStudentInfo($best);
}