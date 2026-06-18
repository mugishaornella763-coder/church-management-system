<?php

namespace Database\Seeders;

use App\Models\Donation;
use App\Models\Event;
use App\Models\Member;
use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create admin user
        User::factory()->create([
            'name' => 'Admin User',
            'email' => 'admin@church.test',
            'password' => bcrypt('password'),
        ]);

        // Create sample members
        $members = Member::factory()->count(20)->create();

        // Create sample donations for members
        foreach ($members as $member) {
            $numDonations = fake()->numberBetween(0, 5);
            if ($numDonations > 0) {
                Donation::factory()
                    ->count($numDonations)
                    ->create([
                        'member_id' => $member->member_id,
                    ]);
            }
        }

        // Create sample events
        Event::factory()->count(8)->create();
    }
}
