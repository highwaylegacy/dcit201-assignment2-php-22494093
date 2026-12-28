<?php
declare(strict_types=1);

// Name: Osei Bonsu Theophilus
// Student ID: 22494093
// Question 4 - Abstraction (Report Exporters) : Exportable interface

interface Exportable
{
    public function export(array $rows): string;

    public function getFileExtension(): string;
}
