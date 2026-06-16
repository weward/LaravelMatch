<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserProfileSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $names = $this->getNames();

        foreach ($names as $name) {
            $userData = [
                'name' => $name,
                'email' => $this->generateEmail($name),
                'email_verified_at' => now()->subDays(rand(11, 30)),
                'password' => Hash::make('password123'),
            ];

            $savedUser = User::create($userData);

            $savedUser->profile()->create([
                'age' => rand(21, 35),
                'profile_image' => $this->generateProfileImageName($name),
                'bio' => $this->generateBio(),
            ]);
        }
    }

    private function generateEmail($name)
    {
        return strtolower($name) . '@example.com';
    }

    private function generateProfileImageName($name)
    {
        return strtolower($name) . '.jpg';
    }

    private function generateBio(): string
    {
        $word = "lorem ipsum dolor sit amet consectetur adipiscing elit sed do eiusmod tempor incididunt ut labore et dolore magna aliquam ut enim ad minim veniam qui";
        $words = explode(' ', $word);

        $length = rand(5, 20);
        $selectedWords = [];
        // Construct a new sentence from the available words, randomized
        for ($i = 0; $i < $length; $i++) {
            $selectedWords[] = $words[array_rand($words)];
        }

        $paragraph = implode(' ', $selectedWords);

        return ucfirst($paragraph) . '.';
    }

    /**
     * Returns a set of users 
     * Note: A corresponding profile image file is existing in the storage/public disk
     */
    private function getNames()
    {
        $names = [
            'Sofia',
            'Liam',
            'Mia',
            'Noah',
            'Emma',
            'Ethan',
            'Ava',
            'Lucas',
            'Isabella',
            'Oliver',
            'Chloe',
            'Henry',
        ];

        return $names;
    }
}
