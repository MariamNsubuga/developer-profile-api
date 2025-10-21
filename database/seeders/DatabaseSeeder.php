<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Profile;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        // User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);


        Profile::create([
        'name' => 'John Doe', 'email' => 'john@example.com', 'location' => 'New York',
        'skills' => ['React', 'Node.js'], 'experience_years' => 5, 'hourly_rate' => 75
        ]);
        
        Profile::create([
            'name' => 'Jane Smith', 'email' => 'jane@example.com', 'location' => 'San Francisco',
            'skills' => ['Vue', 'Python'], 'experience_years' => 3, 'hourly_rate' => 65
        ]);
         



        Profile::create([
            'name' => 'Mike Johnson',
            'email' => 'mike@example.com',
            'location' => 'London, UK',
            'skills' => ['Laravel', 'PHP', 'MySQL'],
            'experience_years' => 7,
            // 'available_for_work' => false,
            'hourly_rate' => 85.00
        ]);

        Profile::create([
            'name' => 'Sarah Wilson',
            'email' => 'sarah@example.com',
            'location' => 'Berlin, Germany',
            'skills' => ['React', 'JavaScript', 'CSS'],
            'experience_years' => 4,
            // 'available_for_work' => true,
            'hourly_rate' => 70.00
        ]);

        Profile::create([
            'name' => 'Alex Chen',
            'email' => 'alex@example.com',
            'location' => 'Toronto, Canada',
            'skills' => ['Vue', 'Laravel', 'PHP'],
            'experience_years' => 6,
            // 'available_for_work' => true,
            'hourly_rate' => 80.00
        ]);
    }
}
