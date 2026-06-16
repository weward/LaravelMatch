<?php

namespace Database\Factories;

use App\Models\Inbox;
use App\Models\Message;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Database\Eloquent\Factories\HasFactory;

/**
 * @extends Factory<Message>
 */
class MessageFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $inbox = Inbox::factory()->create();

        $senderRecipient = [$inbox->sender_id, $inbox->recipient_id];

        return [
            'inbox_id' => $inbox->id,
            'sender_id' => $senderRecipient[rand(0, 1)],
            'content' => fake()->sentence(rand(5, 30), true),
        ];
    }

    public function inbox($inbox = null)
    {
        return $this->state(fn() => [
            'inbox_id' => $inbox->id,
        ]);
    }

    public function sender($user)
    {
        $userId = is_integer($user) ? $user : $user->id;

        return $this->state(fn() => [
            'sender_id' => $userId,
        ]);
    }
}
