<?php

namespace App\Providers;

use App\Domain\Contracts\FiscalGateway;
use App\Domain\Contracts\PaymentGatewayAdapter;
use App\Domain\Contracts\PixProviderAdapter;
use App\Domain\Contracts\PrinterDriver;
use App\Domain\Repositories\SaleRepository;
use App\Domain\Repositories\StockRepository;
use App\Infrastructure\Fiscal\NfephpFiscalGateway;
use App\Infrastructure\Payments\Adapters\StubPixAdapter;
use App\Infrastructure\Payments\Adapters\StubTefAdapter;
use App\Infrastructure\Printing\EscPosPrinterDriver;
use App\Infrastructure\Printing\PdfPrinterDriver;
use App\Infrastructure\Repositories\EloquentSaleRepository;
use App\Infrastructure\Repositories\EloquentStockRepository;
use Illuminate\Support\ServiceProvider;

class PDVServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(SaleRepository::class, EloquentSaleRepository::class);
        $this->app->bind(StockRepository::class, EloquentStockRepository::class);
        $this->app->bind(PaymentGatewayAdapter::class, StubTefAdapter::class);
        $this->app->bind(PixProviderAdapter::class, StubPixAdapter::class);
        $this->app->bind(FiscalGateway::class, NfephpFiscalGateway::class);

        $this->app->bind(PrinterDriver::class, function () {
            if (env('PRINTER_DRIVER', 'escpos') === 'pdf') {
                return new PdfPrinterDriver();
            }

            return new EscPosPrinterDriver();
        });
    }
}
