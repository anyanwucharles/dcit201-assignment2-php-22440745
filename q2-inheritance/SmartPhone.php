<?php
// Name: Anyanwu Charles Chisom | Student ID: 22440745 | Question 2

declare(strict_types=1);

require_once __DIR__ . '/ElectronicItem.php';

class SmartPhone extends ElectronicItem
{
    public function __construct(
        string $name,
        float $price,
        string $sku,
        int $warrantyMonths,
        protected int $storageGb
    ) {
        parent::__construct($name, $price, $sku, $warrantyMonths);

        if ($this->storageGb <= 0) {
            throw new InvalidArgumentException('Storage size must be greater than 0 GB.');
        }
    }

    public function getSummary(): string
    {
        return parent::getSummary() . " | Storage: {$this->storageGb} GB";
    }
}