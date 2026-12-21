<?php
declare(strict_types=1);

namespace App;

class Printer
{
    public static function printStudentInfo(Student $student): void
    {
        echo "Студент: {$student->firstName} {$student->lastName}, "
            . "средний балл: " . number_format($student->getAverage(), 2) . PHP_EOL;
    }

    public static function printGroupInfo(Group $group): void
    {
        echo "Группа: {$group->groupName}" . PHP_EOL;
        echo "Количество студентов: " . count($group->students) . PHP_EOL;
        echo "Общий средний балл: " . number_format($group->getGroupAverage(), 2) . PHP_EOL;
    }
}