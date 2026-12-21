<?php
declare(strict_types=1);

namespace App;

class Group
{
    public string $groupName;
    /** @var Student[] */
    public array $students = [];

    public function __construct(string $groupName)
    {
        $this->groupName = $groupName;
    }

    public function addStudent(Student $student): void
    {
        $this->students[] = $student;
    }

    public function getGroupAverage(): float
    {
        if (count($this->students) === 0) {
            return 0.0;
        }
        $sum = 0.0;
        foreach ($this->students as $student) {
            $sum += $student->getAverage();
        }
        return $sum / count($this->students);
    }

    public function getBestStudent(): ?Student
    {
        $best = null;
        foreach ($this->students as $student) {
            if ($best === null || $student->getAverage() > $best->getAverage()) {
                $best = $student;
            }
        }
        return $best;
    }
}