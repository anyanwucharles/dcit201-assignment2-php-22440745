<?php
// Name: Anyanwu Charles Chisom | Student ID: 22440745 | Question 3

declare(strict_types=1);

interface PaymentMethod
{
    public function getName(): string;

    public function getFee(float $amount): float;
}