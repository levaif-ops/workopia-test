<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\User;

class JobSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Load job listings from file
        $jobListings = include database_path('seeders/data/job_listings.php');

        // Get test user id
        $testUserId = User::where('email', 'testuser@example.com')->value('id');

        // Get all other user ids from User model
        $userIds = User::where('email', '!=', 'testuser@example.com')->pluck('id')->toArray();

        foreach ($jobListings as $index => &$listing) {
            if ($index < 2) { // Assign the first 20 listings to the test user
                // Assign the first 5 listings to the test user
                $listing['user_id'] = $testUserId;
            } else {
                // For the rest, assign a random user_id from the existing users
                $listing['user_id'] = $userIds[array_rand($userIds)];
            }

            // Add timestamps
            $listing['created_at'] = now();
            $listing['updated_at'] = now();

        }
            // Insert job listing into database
        DB::table('job_listings')->insert($jobListings);
        echo "Inserted " . count($jobListings) . " job listings into the database.\n";
    }
}
