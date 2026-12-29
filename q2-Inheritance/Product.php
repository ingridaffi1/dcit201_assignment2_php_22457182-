<?php
// Name: Ingrid Affi Baah | Student ID:22457182 | Question 2: Inheritance
declare(strict_types=1);

class Product
{
    public function __construct(
        protected string $name,   // visible to subclasses
        protected float $price,   // visible to subclasses
        private string $sku       // visible only inside Product
    ) {}

    // final: subclasses may use it but must not override it
    final public function getSku(): string
    {
        return $this->sku;
    }

    public function getPrice(): float
    {
        return $this->price;
    }

    public function getSummary(): string
    {
        return sprintf("%s (%s) - GHS %.2f", $this->name, $this->sku, $this->price);
    }

    // Defined once here; all subclasses inherit it
    public function applyDiscount(float $percent): void
    {
        if ($percent < 0 || $percent > 100) {
            throw new InvalidArgumentException("Discount must be between 0 and 100.");
        }
        $this->price -= $this->price * ($percent / 100);
    }
}