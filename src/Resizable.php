<?php
declare(strict_types=1);

interface Resizable
{
    public function resize(float $factor): void;
}
