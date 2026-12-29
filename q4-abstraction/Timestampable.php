<?php
// Name:Ingrid Affi Baah | Student ID: 22457182 | Question 4: Abstraction
declare(strict_types=1);

trait Timestampable
{
    public function stamp(string $date): string
    {
        return "Generated on {$date}";
    }
}