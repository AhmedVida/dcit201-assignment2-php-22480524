<?php
declare(strict_types=1);
// Ahmed Vida | 22480524 | Q2
require_once __DIR__ . '/ElectronicItem.php';

class SmartPhone extends ElectronicItem
{
    public function __construct(
        string $name,
        float $price,
        string $sku,
        int $warrantyMonths,
        private int $storageGb
    ) {
        parent::__construct($name, $price, $sku, $warrantyMonths);
    }

    public function getSummary(): string
    {
        return parent::getSummary() . ' | Storage: ' . $this->storageGb . ' GB';
    }
}
