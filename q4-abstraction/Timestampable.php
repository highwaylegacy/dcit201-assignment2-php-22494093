<?php
declare(strict_types=1);

// Name: Osei Bonsu Theophilus
// Student ID: 22494093
// Question 4 - Abstraction (Report Exporters) : Timestampable trait

trait Timestampable
{
    public function stamp(string $date): string
    {
        return "Generated on {$date}";
    }
}
