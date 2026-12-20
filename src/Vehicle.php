<?php
declare(strict_types=1);

class Vehicle
{
    private const FIRST_CAR_YEAR = 1886;

    private string $brand;
    private string $model;
    private int $year;

    public function __construct(string $brand, string $model, int $year)
    {
        if ($year < self::FIRST_CAR_YEAR) {
            throw new InvalidArgumentException(
                'Year must be ' . self::FIRST_CAR_YEAR . ' or later.'
            );
        }
        if ($year > (int) date('Y') + 1) {
            throw new InvalidArgumentException('Year cannot be in the far future.');
        }
        $this->brand = $brand;
        $this->model = $model;
        $this->year  = $year;
    }

    public function getBrand(): string { return $this->brand; }
    public function getModel(): string { return $this->model; }
    public function getYear(): int     { return $this->year; }

    public function getDetails(): string
    {
        return "{$this->year} {$this->brand} {$this->model}";
    }
}
