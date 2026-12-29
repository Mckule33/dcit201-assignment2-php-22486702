<?php
declare(strict_types=1);

/*
 Name: Mawulawoe Kodjo Kulekpo
 Student ID: 22486702
 Question: 4 - Abstraction
*/

interface Exportable
{
    public function export(array $rows): string;

    public function getFileExtension(): string;
}
