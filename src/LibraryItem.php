<?php
declare(strict_types=1);

class LibraryItem
{
    protected int $id;
    protected string $title;
    protected int $year;

    public function __construct(int $id, string $title, int $year)
    {
        $this->id = $id;
        $this->title = $title;
        $this->year = $year;
    }

    public function getId(): int      { return $this->id; }
    public function getTitle(): string { return $this->title; }
    public function getYear(): int    { return $this->year; }

    public function getInfo(): string
    {
        return "[#{$this->id}] {$this->title} ({$this->year})";
    }
}
