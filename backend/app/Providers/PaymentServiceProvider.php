<?php

namespace App\Providers;

use App\Payments\NullGateway;
use App\Payments\PaymentGatewayInterface;
use Illuminate\Support\ServiceProvider;

class PaymentServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $driver = config('payments.driver', 'null');
        $this->app->bind(PaymentGatewayInterface::class, function() use ($driver){
            return match($driver){
                default => new NullGateway(),
            };
        });
    }
}
