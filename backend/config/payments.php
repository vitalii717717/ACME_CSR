<?php

return [
    'driver' => env('PAYMENT_DRIVER','null'),
    'stripe' => ['key'=>env('STRIPE_KEY'), 'secret'=>env('STRIPE_SECRET')],
    'paypal' => ['client_id'=>env('PAYPAL_CLIENT_ID'),'secret'=>env('PAYPAL_SECRET')],
];
