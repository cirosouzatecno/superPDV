<?php

namespace App\Infrastructure\Printing;

use App\Domain\Contracts\PrinterDriver;

class PrinterService
{
    public function __construct(private readonly PrinterDriver $driver)
    {
    }

    public function printReceipt(string $payload): void
    {
        $this->driver->printText($payload);
    }

    public function printPdf(string $filePath): void
    {
        $this->driver->printPdf($filePath);
    }
}
