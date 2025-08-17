<?php

namespace Database\Factories;

use App\Models\Campaign;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class CampaignFactory extends Factory
{
    protected $model = Campaign::class;

    public function definition(): array
    {
        $cats = ['Education','Environment','Health'];
        $deps = ['Engineering','Sustainability','HR','Marketing'];
        return [
            'owner_id' => User::factory(),
            'title' => $this->faker->sentence(4),
            'summary' => $this->faker->sentence(),
            'description' => $this->faker->paragraph(),
            'category' => $this->faker->randomElement($cats),
            'department' => $this->faker->randomElement($deps),
            'image_url' => 'https://images.unsplash.com/photo-1500530855697-b586d89ba3ee?w=1200&h=600&fit=crop',
            'media' => ['https://images.unsplash.com/photo-1500530855697-b586d89ba3ee?w=640&h=360&fit=crop'],
            'goal_amount' => $this->faker->numberBetween(10000, 80000),
            'match_percentage' => $this->faker->randomElement([0,30,50,60]),
            'starts_at' => now()->subDays($this->faker->numberBetween(1,30)),
            'ends_at' => now()->addDays($this->faker->numberBetween(7,60)),
            'status' => 'active',
        ];
    }
}
