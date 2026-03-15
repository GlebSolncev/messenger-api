<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\Message;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Message>
 */
class MessageFactory extends Factory
{
    protected $model = Message::class;

    public function definition(): array
    {
        return [
            'sender_id' => User::factory(),
            'receiver_id' => User::factory(),
            'content' => $this->faker->realText(),
            'is_read' => false,
        ];
    }

    public function receiverId(int $id): static
    {
        return $this->state(fn (array $attributes) => [
            'receiver_id' => $id,
        ]);
    }

    public function senderId(int $id): static
    {
        return $this->state(fn (array $attributes) => [
            'sender_id' => $id,
        ]);
    }

    public function read(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_read' => true,
        ]);
    }
}
