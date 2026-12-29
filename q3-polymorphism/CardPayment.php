<?php
// Name:Ingrid Affi Baah | Student ID:22457182 | Question 3: Polymorphism
declare(strict_types=1);

require_once __DIR__ . '/PaymentMethod.php';

class CardPayment implements PaymentMethod
{
    public function __construct(private string $cardNumber)
    {
        if (!preg_match('/^\d{12,19}$/', $cardNumber)) {
            throw new InvalidArgumentException("Card number must be 12-19 digits.");
        }
    }

    public function getName(): string
    {
        return "Card ending " . substr($this->cardNumber, -4);
    }

    public function getFee(float $amount): float
    {
        return round($amount * 0.025, 2); // 2.5%
    }
}