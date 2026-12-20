<?php
declare(strict_types=1);

require_once __DIR__ . '/LibraryItem.php';

class Book extends LibraryItem
{
    private string $author;
    private int $pages;

    public function __construct(int $id, string $title, int $year, string $author, int $pages)
    {
        parent::__construct($id, $title, $year);
        $this->author = $author;
        $this->pages = $pages;
    }

    public function getInfo(): string
    {
        return parent::getInfo() . " - Book by {$this->author}, {$this->pages} pages";
    }
}
