<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Job;

class BookmarkSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get test user
        $user = User::where('email', 'testuser@example.com')->firstOrFail();

        // Get all job ids  
        $jobIds = Job::pluck('id')->toArray();

        // Randomly bookmark some jobs for the test user
        $randomJobs = array_rand($jobIds, 3);

        // Attach the selected jobs to the user's bookmarks
        foreach ($randomJobs as $jobId) {
            $user->bookmarkedJobs()->attach($jobIds[$jobId]);
        }
    }
}
