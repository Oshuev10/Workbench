<?php
declare(strict_types=1);

namespace App;

class Student
{
    public string $firstName;
    public string $lastName;
    /** @var float[]|int[] */
    public array $grades = [];

    public function __construct(string $firstName, string $lastName)
    {
        $this->firstName = $firstName;
        $this->lastName = $lastName;
    }

    public function addGrade(int|float $grade): void
    {
        $this->grades[] = $grade;
    }

    public function getAverage(): float
    {
        if (count($this->grades) === 0) {
            return 0.0;
        }
        return array_sum($this->grades) / count($this->grades);
    }
}