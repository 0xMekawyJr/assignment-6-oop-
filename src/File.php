<?php
declare(strict_types=1);

class File
{
    private string $name;
    private float $size; // in KB

    public function __construct(string $name, float $size)
    {
        if ($size < 0) {
            throw new InvalidArgumentException('Size cannot be negative.');
        }
        $this->name = $name;
        $this->size = $size;
    }

    public function getName(): string { return $this->name; }
    public function getSize(): float  { return $this->size; }

    /** @param File[] $files */
    public static function getTotalSize(array $files): float
    {
        $total = 0.0;
        foreach ($files as $file) {
            if (!$file instanceof File) {
                throw new InvalidArgumentException('All items must be File objects.');
            }
            $total += $file->getSize();
        }
        return $total;
    }
}
