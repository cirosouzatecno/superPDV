<?php

namespace App\Infrastructure\Printing;

use App\Domain\Contracts\PrinterDriver;
use Mike42\Escpos\Printer;
use Mike42\Escpos\PrintConnectors\NetworkPrintConnector;

class EscPosPrinterDriver implements PrinterDriver
{
    public function printText(string $payload): void
    {
        $host = env('PRINTER_HOST', '127.0.0.1');
        $port = (int) env('PRINTER_PORT', 9100);

        $connector = new NetworkPrintConnector($host, $port);
        $printer = new Printer($connector);

        $printer->text($payload . PHP_EOL);
        $printer->cut();
        $printer->close();
    }

    public function printPdf(string $filePath): void
    {
        $this->printText('[PDF] ' . $filePath);
    }
}
