<?php
declare(strict_types=1);
// Ahmed Vida | 22480524 | Q2
// This separate example intentionally demonstrates a final-method error.
require __DIR__ . '/Product.php';

class FoodItem extends Product
{
    public function getSku(): string
    {
        return 'FD-NEW';
    }
}
