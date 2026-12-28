<?php
declare(strict_types=1);
// Ahmed Vida | 22480524 | Q2
require_once __DIR__ . '/Product.php';

class FoodItem extends Product
{
    public function __construct(
        string $name,
        float $price,
        string $sku,
        private string $expiryDate
    ) {
        parent::__construct($name, $price, $sku);
    }

    public function isExpired(string $today): bool
    {
        // Dates in Y-m-d order can be compared as strings.
        return $this->expiryDate < $today;
    }

    public function getSummary(): string
    {
        return parent::getSummary() . ' | Expiry: ' . $this->expiryDate;
    }
}
