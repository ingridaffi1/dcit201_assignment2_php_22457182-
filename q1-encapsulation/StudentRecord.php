<?php
// Name: Ingrid Affi Baah | Student ID: 22457182| Question 1: Encapsulation
declare(strict_types=1);

class StudentRecord
{
    // Private array: course code => score. Only this class can touch it.
    private array $scores = [];

    public function __construct(
        public readonly string $studentId, // public + readonly: readable anywhere, set once
        private string $name               // private: only this class can read/write
    ) {
        // ID must be exactly 8 digits
        if (!preg_match('/^\d{8}$/', $studentId)) {
            throw new InvalidArgumentException("Student ID must be exactly 8 digits.");
        }
        // Reuse setName so the constructor also rejects an empty name
        $this->setName($name);
    }

    public function setName(string $name): void
    {
        $name = trim($name);              // remove leading/trailing spaces
        if ($name === '') {
            throw new InvalidArgumentException("Name cannot be empty.");
        }
        $this->name = $name;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function addScore(string $courseCode, float $score): bool
    {
        // Course code: 4 capital letters, a space, 3 digits (e.g. "DCIT 201")
        if (!preg_match('/^[A-Z]{4} \d{3}$/', $courseCode)) {
            return false;
        }
        // Score must be between 0 and 100 inclusive
        if ($score < 0 || $score > 100) {
            return false;
        }
        // Reject duplicate course
        if (array_key_exists($courseCode, $this->scores)) {
            return false;
        }
        $this->scores[$courseCode] = $score;
        return true;
    }

    public function getScore(string $courseCode): float
    {
        // Return the score, or throw if the course was never added
        if (!array_key_exists($courseCode, $this->scores)) {
            throw new InvalidArgumentException("Course $courseCode has not been added.");
        }
        return $this->scores[$courseCode];
    }

    public function getCourseCount(): int
    {
        return count($this->scores);
    }

    public function getAverage(): float
    {
        if ($this->getCourseCount() === 0) {
            return 0.0;
        }
        return round(array_sum($this->scores) / $this->getCourseCount(), 2);
    }

    public function getGrade(string $courseCode): string
    {
        if (!array_key_exists($courseCode, $this->scores)) {
            return "N/A";
        }
        $score = $this->scores[$courseCode];

        // match expression with true: each arm is a boolean condition
        return match (true) {
            $score >= 80 => 'A',
            $score >= 75 => 'B+',
            $score >= 70 => 'B',
            $score >= 65 => 'C+',
            $score >= 60 => 'C',
            $score >= 55 => 'D+',
            $score >= 50 => 'D',
            $score >= 45 => 'E',
            default      => 'F',
        };
    }
}