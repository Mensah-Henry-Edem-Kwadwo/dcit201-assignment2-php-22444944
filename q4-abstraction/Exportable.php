<?php declare(strict_types=1);

// Name: Mensah Henry Edem Kwadwo
// Student ID: 22444944
// Question 4: Exportable Interface

interface Exportable
{
    public function export(array $rows): string;

    public function getFileExtension(): string;
}
