<?php
declare(strict_types=1);

require_once __DIR__ . '/LibraryItem.php';

class DVD extends LibraryItem
{
    private int $durationMinutes;
    private int $regionCode;

    public function __construct(int $id, string $title, int $year, int $durationMinutes, int $regionCode)
    {
        parent::__construct($id, $title, $year);
        $this->durationMinutes = $durationMinutes;
        $this->regionCode = $regionCode;
    }

    public function getInfo(): string
    {
        return parent::getInfo()
            . " - DVD, {$this->durationMinutes} min, region {$this->regionCode}";
    }
}
