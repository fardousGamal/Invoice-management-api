<?php

namespace App\Providers;

use App\Contracts\Repositories\ContractRepositoryInterface;
use App\Contracts\Repositories\InvoiceRepositoryInterface;
use App\Contracts\Repositories\PaymentRepositoryInterface;
use App\Repositories\EloquentContractRepository;
use App\Repositories\EloquentInvoiceRepository;
use App\Repositories\EloquentPaymentRepository;
use App\Services\Tax\MunicipalCalculator;
use App\Services\Tax\VATCalculator;
use App\Services\TaxService;
use Illuminate\Support\ServiceProvider;


class RepositoryServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // Repositories
        $this->app->bind(ContractRepositoryInterface::class, EloquentContractRepository::class);
        $this->app->bind(InvoiceRepositoryInterface::class, EloquentInvoiceRepository::class);
        $this->app->bind(PaymentRepositoryInterface::class, EloquentPaymentRepository::class);

        // Tax System (The Strategy Pattern Setup)
        $this->app->singleton(TaxService::class, function ($app) {
            return new TaxService([
                new VATCalculator(),
                new MunicipalCalculator(),
            ]);
        });
    }
}
