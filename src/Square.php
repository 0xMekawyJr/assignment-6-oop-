<?php
declare(strict_types=1);

require_once __DIR__ . '/Resizable.php';

class Square implements Resizable
{
    private float $side;

    public function __construct(float $side)
    {
        if ($side <= 0) {
            throw new InvalidArgumentException('Side must be greater than 0.');
        }
        $this->side = $side;
    }

    public function resize(float $factor): void
    {
        if ($factor <= 0) {
            throw new InvalidArgumentException('Resize factor must be greater than 0.');
        }
        $this->side *= $factor;
    }

    public function getSide(): float
    {
        return $this->side;
    }

    public function getArea(): float
    {
        return $this->side ** 2;
    }
}
