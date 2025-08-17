<?php

namespace App\Payments;

interface PaymentGatewayInterface
{
    /**
     * @return array{status:string, reference:string, meta?:array}
     */
    public function charge(string $currency, int $amountMinor, array $params = []): array;
}
