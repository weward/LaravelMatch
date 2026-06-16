<?php

namespace Database\Seeders;

use App\Models\User;
use App\Services\UserProfileService;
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
        $this->call([UserProfileSeeder::class]);

        $user = User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        $profileData = [
            'age' => rand(19, 55),
            'bio' => 'Lorem ipsum dolor, sit amet consectetur adipisicing elit. Vel quaerat odit.',
        ];

        (new UserProfileService)->create($user, $profileData);
    }
}
