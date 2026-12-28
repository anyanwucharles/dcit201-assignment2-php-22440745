<?php
// Name: Anyanwu Charles Chisom | Student ID: 22440745 | Question 4

declare(strict_types=1);

trait Timestampable
{
    public function stamp(string $date): string
    {
        return "Generated on {$date}";
    }
}