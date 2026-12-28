<?php
declare(strict_types=1);
// Ahmed Vida | 22480524 | Q3

enum Network: string
{
    case MTN = 'MTN';
    case Telecel = 'Telecel';
    case AirtelTigo = 'AirtelTigo';
}

interface PaymentMethod
{
    public function getName(): string;
    public function getFee(float $amount): float;
}

class MobileMoney implements PaymentMethod
{
    public function __construct(private Network $network, private string $phone)
    {
        if (preg_match('/^0[0-9]{9}$/D', $phone) !== 1) {
            throw new InvalidArgumentException('Enter 10 digits beginning with 0.');
        }
    }

    public function getName(): string
    {
        return 'Mobile Money (' . $this->network->value . ')';
    }

    public function getFee(float $amount): float
    {
        return round($amount / 100, 2);
    }
}

class CardPayment implements PaymentMethod
{
    public function __construct(private string $cardNumber) {}

    public function getName(): string
    {
        return 'Card ending ' . substr($this->cardNumber, -4);
    }

    public function getFee(float $amount): float
    {
        return round($amount * 0.025, 2);
    }
}

class CashPayment implements PaymentMethod
{
    public function getName(): string
    {
        return 'Cash';
    }

    public function getFee(float $amount): float
    {
        return 0.0;
    }
}

class BankTransfer implements PaymentMethod
{
    public function __construct(private string $bankName) {}

    public function getName(): string
    {
        return 'Transfer through ' . $this->bankName;
    }

    public function getFee(float $amount): float
    {
        return 3.50;
    }
}

function checkout(PaymentMethod $method, float $amount): string
{
    $fee = $method->getFee($amount);
    return sprintf(
        'GHS %.2f via %s | Fee GHS %.2f | Total GHS %.2f',
        $amount,
        $method->getName(),
        $fee,
        $amount + $fee
    );
}
