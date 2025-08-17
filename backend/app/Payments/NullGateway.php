<?php

namespace App\Payments;

use Illuminate\Support\Str;

class NullGateway implements PaymentGatewayInterface
{
    public function charge(string $currency, int $amountMinor, array $params = []): array
    {
        return ['status' => 'succeeded', 'reference' => (string) Str::uuid(), 'meta' => ['mock' => true, 'params' => $params]];
    }
}
