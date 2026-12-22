<?php

declare(strict_types=1);

class Student
{
    private string $firstName;
    private string $lastName;
    /** @var float[] */
    private array $grades = [];

    public function __construct(string $firstName, string $lastName)
    {
        $this->firstName = $firstName;
        $this->lastName = $lastName;
    }

    public function getFirstName(): string
    {
        return $this->firstName;
    }

    public function getLastName(): string
    {
        return $this->lastName;
    }

    /** @return float[] */
    public function getGrades(): array
    {
        return $this->grades;
    }

    public function addGrade(float $grade): void
    {
        if ($grade < 0 || $grade > 100) {
            throw new InvalidArgumentException("Оценка должна быть от 0 до 100, получено: $grade");
        }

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

class Group
{
    private string $groupName;
    /** @var Student[] */
    private array $students = [];

    public function __construct(string $groupName)
    {
        $this->groupName = $groupName;
    }

    public function getGroupName(): string
    {
        return $this->groupName;
    }

    /** @return Student[] */
    public function getStudents(): array
    {
        return $this->students;
    }

    public function addStudent(Student $student): void
    {
        $this->students[] = $student;
    }

    public function getGroupAverage(): float
    {
        $allGrades = [];
        foreach ($this->students as $student) {
            array_push($allGrades, ...$student->getGrades());
        }

        if (count($allGrades) === 0) {
            return 0.0;
        }

        return array_sum($allGrades) / count($allGrades);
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

function printStudentInfo(Student $student): void
{
    printf(
        "Студент: %s %s, средний балл: %.2f\n",
        $student->getFirstName(),
        $student->getLastName(),
        $student->getAverage()
    );
}

function printGroupInfo(Group $group): void
{
    printf("Группа: %s\n", $group->getGroupName());
    printf("Количество студентов: %d\n", count($group->getStudents()));
    printf("Общий средний балл: %.2f\n", $group->getGroupAverage());
}

$ivan = new Student('Иван', 'Петров');
$ivan->addGrade(85);
$ivan->addGrade(90);
$ivan->addGrade(78);

$anna = new Student('Анна', 'Смирнова');
$anna->addGrade(95);
$anna->addGrade(92);
$anna->addGrade(98);

$oleg = new Student('Олег', 'Кузнецов');
$oleg->addGrade(70);
$oleg->addGrade(65);
$oleg->addGrade(80);

$group = new Group('ИС-21');
$group->addStudent($ivan);
$group->addStudent($anna);
$group->addStudent($oleg);

echo "=== Студенты ===\n";
foreach ($group->getStudents() as $student) {
    printStudentInfo($student);
}

echo "\n=== Группа ===\n";
printGroupInfo($group);

echo "\n=== Лучший студент ===\n";
$best = $group->getBestStudent();
if ($best !== null) {
    printStudentInfo($best);
}