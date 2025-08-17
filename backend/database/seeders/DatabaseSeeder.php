<?php

namespace Database\Seeders;

use App\Models\Campaign;
use App\Models\Donation;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Admin
        User::query()->updateOrCreate(
            ['email' => 'admin@acme.test'],
            ['name'=>'Admin User','password'=>Hash::make('password'),'role'=>'SuperManager','department'=>'Engineering','status'=>'active']
        );

        // Create users with different departments for leaderboard
        $departments = ['Engineering', 'Marketing', 'Sales', 'HR', 'Finance', 'Operations'];
        foreach ($departments as $department) {
            User::factory()->count(3)->create(['department' => $department, 'role' => 'Owner']);
        }

        // Create additional users
        User::factory(5)->create();

        // Create campaigns with more realistic data
        Campaign::factory()
            ->count(6)
            ->create()
            ->each(function(Campaign $c){
                // Get all users to distribute donations across them
                $users = User::all();
                
                // Create completed one-time donations
                for ($i = 0; $i < 5; $i++) {
                    Donation::factory()->create([
                        'user_id' => $users->random()->id,
                        'campaign_id' => $c->id, 
                        'status' => 'completed',
                        'is_recurring' => false,
                        'amount' => rand(25, 200),
                        'created_at' => now()->subDays(rand(1, 30))
                    ]);
                }
                
                // Create completed recurring donations
                for ($i = 0; $i < 3; $i++) {
                    Donation::factory()->create([
                        'user_id' => $users->random()->id,
                        'campaign_id' => $c->id, 
                        'status' => 'completed',
                        'is_recurring' => true,
                        'amount' => rand(50, 150),
                        'created_at' => now()->subDays(rand(1, 30))
                    ]);
                }
                
                // Create pending donations
                for ($i = 0; $i < 2; $i++) {
                    Donation::factory()->create([
                        'user_id' => $users->random()->id,
                        'campaign_id' => $c->id, 
                        'status' => 'pending',
                        'is_recurring' => false,
                        'amount' => rand(30, 100),
                        'created_at' => now()->subDays(rand(1, 7))
                    ]);
                }
            });

        // Create some donations for the admin user
        $adminUser = User::where('email', 'admin@acme.test')->first();
        if ($adminUser) {
            // Get a campaign to donate to
            $campaign = Campaign::first();
            if ($campaign) {
                // Create some donations for admin user
                Donation::factory()->create([
                    'user_id' => $adminUser->id,
                    'campaign_id' => $campaign->id,
                    'status' => 'completed',
                    'is_recurring' => false,
                    'amount' => 150,
                    'created_at' => now()->subDays(5)
                ]);
                
                Donation::factory()->create([
                    'user_id' => $adminUser->id,
                    'campaign_id' => $campaign->id,
                    'status' => 'completed',
                    'is_recurring' => true,
                    'amount' => 75,
                    'created_at' => now()->subDays(10)
                ]);
                
                Donation::factory()->create([
                    'user_id' => $adminUser->id,
                    'campaign_id' => $campaign->id,
                    'status' => 'completed',
                    'is_recurring' => true,
                    'amount' => 100,
                    'created_at' => now()->subDays(15)
                ]);
                
                Donation::factory()->create([
                    'user_id' => $adminUser->id,
                    'campaign_id' => $campaign->id,
                    'status' => 'pending',
                    'is_recurring' => false,
                    'amount' => 50,
                    'created_at' => now()->subDays(2)
                ]);
            }
        }

        // Default settings
        Setting::query()->updateOrCreate(['key'=>'company.matching'], ['value'=>['defaultPercentage'=>50,'enabled'=>true]]);
        Setting::query()->updateOrCreate(['key'=>'ui.allowedCategories'], ['value'=>['Education','Environment','Health']]);
    }
}
