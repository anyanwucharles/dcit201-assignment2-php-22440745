<?php
// Name: Anyanwu Charles Chisom | Student ID: 22440745 | Question 4

declare(strict_types=1);

interface Exportable
{
    /** @param array<int, array<string, string|int|float>> $rows */
    public function export(array $rows): string;

    public function getFileExtension(): string;
}