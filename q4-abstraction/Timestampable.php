<?php
// Name: Matthew Bondzie | Student ID: 22479024 | Question 4
declare(strict_types=1);

trait Timestampable
{
    public function stamp(string $date): string
    {
        return 'Generated on ' . $date;
    }
}
