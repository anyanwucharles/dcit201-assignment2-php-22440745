<?php
// Name: Anyanwu Charles Chisom | Student ID: 22440745 | Question 3

declare(strict_types=1);

require_once __DIR__ . '/PaymentMethod.php';

class CardPayment implements PaymentMethod
{
    private string $last4;

    public function __construct(string $cardNumber)
    {
        $digitsOnly = preg_replace('/\D/', '', $cardNumber) ?? '';
        if (strlen($digitsOnly) < 4) {
            throw new InvalidArgumentException('Card number must have at least 4 digits.');
        }

        $this->last4 = substr($digitsOnly, -4);
    }

    public function getName(): string
    {
        return "Card ending in {$this->last4}";
    }

    public function getFee(float $amount): float
    {
        return round($amount * 0.025, 2);
    }
}