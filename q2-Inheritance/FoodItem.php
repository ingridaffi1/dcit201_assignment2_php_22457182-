<?php
// Name: Ingrid Affi Baah | Student ID: 22457182| Question 2: Inheritance
declare(strict_types=1);

require_once __DIR__ . '/Product.php';

class FoodItem extends Product
{
    public function __construct(
        string $name,
        float $price,
        string $sku,
        private string $expiryDate   // Y-m-d
    ) {
        parent::__construct($name, $price, $sku);
        $dt = DateTime::createFromFormat('Y-m-d', $expiryDate);
        if (!$dt || $dt->format('Y-m-d') !== $expiryDate) {
            throw new InvalidArgumentException("Expiry date must be in Y-m-d format.");
        }
    }

    public function isExpired(string $today): bool
    {
        // String comparison works for ISO dates (Y-m-d)
        return $this->expiryDate < $today;
    }

    public function getSummary(): string
    {
        return parent::getSummary() . " | Expires: {$this->expiryDate}";
    }
}