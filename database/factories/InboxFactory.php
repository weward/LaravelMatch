<?php

namespace Database\Factories;

use App\Models\Inbox;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Inbox>
 */
class InboxFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'sender_id' => User::factory()->create(),
            'recipient_id' => User::factory()->create(),
        ];
    }

    public function sender($user)
    {
        $userId = is_integer($user) ? $user : $user->id;

        return $this->state(fn() => [
            'sender_id' => $userId,
        ]);
    }

    public function recipient($user)
    {
        $userId = is_integer($user) ? $user : $user->id;

        return $this->state(fn() => [
            'recipient_id' => $userId,
        ]);
    }
}
