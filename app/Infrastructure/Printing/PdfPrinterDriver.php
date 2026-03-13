<?php

namespace App\Infrastructure\Printing;

use App\Domain\Contracts\PrinterDriver;
use Barryvdh\DomPDF\Facade\Pdf;

class PdfPrinterDriver implements PrinterDriver
{
    public function printText(string $payload): void
    {
        $directory = storage_path('app/prints');
        if (!is_dir($directory)) {
            mkdir($directory, 0755, true);
        }

        $pdf = Pdf::loadHTML('<pre>' . e($payload) . '</pre>');
        $path = $directory . '/print_' . time() . '.pdf';
        $pdf->save($path);
    }

    public function printPdf(string $filePath): void
    {
        // Placeholder for printer-side PDF handling.
    }
}
