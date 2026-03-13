<?php

namespace App\Domain\Contracts;

interface PrinterDriver
{
    public function printText(string $payload): void;

    public function printPdf(string $filePath): void;
}
