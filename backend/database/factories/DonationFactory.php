<?php

namespace Database\Factories;

use App\Models\Donation;
use App\Models\Campaign;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class DonationFactory extends Factory
{
    protected $model = Donation::class;

    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'campaign_id' => Campaign::factory(),
            'amount' => $this->faker->numberBetween(10,200),
            'currency' => 'EUR',
            'status' => 'completed',
            'method' => 'card',
            'is_recurring' => false,
            'is_anonymous' => false,
            'payment_gateway' => 'null',
            'payment_reference' => (string) \Illuminate\Support\Str::uuid(),
            'meta' => null,
        ];
    }

    public function pending(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'pending',
        ]);
    }
}
