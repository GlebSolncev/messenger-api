<?php

declare(strict_types=1);

namespace Tests\Feature\Api;

use App\Events\MessageSent;
use App\Models\Message;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Event;
use Tests\TestCase;

class MessageTest extends TestCase
{
    use RefreshDatabase;

    private User $user;

    protected function setUp(): void
    {
        parent::setUp();
        $this->user = User::factory()->create();
    }

    public function testCanSendMessageAndBroadcastEvent(): void
    {
        Event::fake([MessageSent::class]);
        $receiver = User::factory()->create();

        $response = $this->actingAs($this->user)
            ->postJson('/api/messages', [
                'receiver_id' => $receiver->id,
                'content' => 'Senior message content',
            ]);

        $response->assertStatus(201);

        $this->assertDatabaseHas('messages', [
            'sender_id' => $this->user->id,
            'receiver_id' => $receiver->id,
            'content' => 'Senior message content',
        ]);

        Event::assertDispatched(MessageSent::class);
    }

    public function testCanFetchMessageList(): void
    {
        Message::factory()->count(5)->create([
            'receiver_id' => $this->user->id
        ]);

        $response = $this->actingAs($this->user)
            ->getJson('/api/messages');

        $response
            ->assertOk()
            ->assertJsonStructure(['data', 'links', 'meta']);
    }

    public function testMarkAsReadMessage(): void
    {
        $message = Message::factory()->create([
            'receiver_id' => $this->user->id,
            'is_read' => false,
        ]);

        $response = $this->actingAs($this->user)
            ->patchJson("/api/messages/mark-as-read/{$message->id}");

        $response->assertSuccessful();
        $this->assertTrue($message->fresh()->is_read);
    }
}
