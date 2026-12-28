<?php
class StudentRecord {
    private array $scores = [];
    public function __construct(public readonly string $studentId, private string $name) {
        if (!preg_match('/^\d{8}$/', $studentId)) throw new InvalidArgumentException('Student ID must be exactly 8 digits.');
        $this->setName($name);
    }
    public function setName(string $name): void {
        $trimmed = trim($name);
        if ($trimmed === '') throw new InvalidArgumentException('Name cannot be empty.');
        $this->name = $trimmed;
    }
    public function getName(): string { return $this->name; }
    public function addScore(string $courseCode, float $score): bool {
        if (!preg_match('/^[A-Z]{4} \d{3}$/', $courseCode) || $score < 0.0 || $score > 100.0 || array_key_exists($courseCode, $this->scores)) return false;
        $this->scores[$courseCode] = $score;
        return true;
    }
    public function getScore(string $courseCode): ?float { return $this->scores[$courseCode] ?? null; }
    public function getCourseCount(): int { return count($this->scores); }
    public function getAverage(): float { return empty($this->scores) ? 0.0 : round(array_sum($this->scores) / count($this->scores), 2); }
    public function getGrade(string $courseCode): string {
        if (!array_key_exists($courseCode, $this->scores)) return 'N/A';
        $s = (int) floor($this->scores[$courseCode]);
        return match (true) {
            $s >= 80 && $s <= 100 => 'A', $s >= 75 && $s <= 79 => 'B+', $s >= 70 && $s <= 74 => 'B',
            $s >= 65 && $s <= 69 => 'C+', $s >= 60 && $s <= 64 => 'C', $s >= 55 && $s <= 59 => 'D+',
            $s >= 50 && $s <= 54 => 'D', $s >= 45 && $s <= 49 => 'E', $s >= 0 && $s <= 44 => 'F',
            default => 'N/A',
        };
    }
}

