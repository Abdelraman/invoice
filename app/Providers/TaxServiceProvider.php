<?php

namespace App\Providers;

use App\Services\Tax\Calculators\MunicipalFeeCalculator;
use App\Services\Tax\Calculators\VATCalculator;
use App\Services\Tax\TaxService;
use Illuminate\Support\ServiceProvider;

class TaxServiceProvider extends ServiceProvider
{
    public function register()
    {
 
        $this->app->singleton(VATCalculator::class);
        $this->app->singleton(MunicipalFeeCalculator::class);


        $this->app->singleton(TaxService::class, function ($app) {
            return new TaxService([
                $app->make(VATCalculator::class),
                $app->make(MunicipalFeeCalculator::class),
            ]);
        });
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        //
    }
}
