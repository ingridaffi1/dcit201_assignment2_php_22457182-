<?php
// Name: Ingrid Affi Baah| Student ID:22457182 | Question 3: Polymorphism
declare(strict_types=1);

interface PaymentMethod
{
    public function getName(): string;
    public function getFee(float $amount): float;
}