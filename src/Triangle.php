<?php
declare(strict_types=1);

require_once __DIR__ . '/Shape.php';

class Triangle extends Shape
{
    private float $base;
    private float $height;

    public function __construct(float $base, float $height)
    {
        if ($base <= 0 || $height <= 0) {
            throw new InvalidArgumentException('Base and height must be positive.');
        }
        $this->base = $base;
        $this->height = $height;
    }

    public function calculateArea(): float
    {
        return 0.5 * $this->base * $this->height;
    }
}
