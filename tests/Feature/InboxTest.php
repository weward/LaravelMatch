<?php

namespace Tests\Feature;

use App\Enums\ProfileFilterOptions;
use App\Models\Inbox;
use App\Models\Message;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Testing\Fluent\AssertableJson;
use Inertia\Testing\AssertableInertia as Assert;
use Override;
use Tests\TestCase;

class InboxTest extends TestCase
{
    use RefreshDatabase;

    protected $user;

    #[Override]
    public function setUp(): void
    {
        parent::setUp();

        $this->user = User::factory()->create();
    }

    public function test_inbox_screen_can_be_rendered(): void
    {
        $response = $this->get(route('inbox.index'));

        $response->assertStatus(302);
    }

    public function test_inbox_page_is_loading_the_data(): void
    {
        $this->actingAs($this->user);

        $inboxes = Inbox::factory()->sender($this->user->id)->count(3)->create();

        $response = $this->get(route('inbox.index'));

        $response->assertStatus(200);

        $response->assertInertia(
            fn(Assert $page) =>
            $page->component('inbox/Index')
                ->has('entities', 3)
                ->where('entities.0.id', $inboxes[2]->id)   // DESC 
                ->where('entities.1.id', $inboxes[1]->id)
                ->where('entities.2.id', $inboxes[0]->id)
                ->etc()
        );
    }

    public function test_inbox_loads_only_the_inbox_records_where_the_user_is_a_participant_of(): void
    {
        $this->actingAs($this->user);
        // Between authUser and User1
        $inbox = Inbox::factory()->sender($this->user->id)->create();
        // Between authUser and User2
        $inbox2 = Inbox::factory()->recipient($this->user->id)->create();
        // Random inbox records between other users
        $randomInbox = Inbox::factory()->count(2)->create();

        $authUserInbox = Inbox::participant($this->user->id)->get();
        $totalAuthUserInbox = $authUserInbox->count();

        $totalInboxes = $totalAuthUserInbox + $randomInbox->count();

        $this->assertEquals(4, $totalInboxes);
        // $this->assertEquals(10, $totalMessages);

        $response = $this->get(route('inbox.index'));

        $response->assertStatus(200);

        $response->assertInertia(
            fn(Assert $page) =>
            $page->component('inbox/Index')
                ->has('entities')
                ->has('entities', $totalAuthUserInbox)
                ->where('entities.0.id', $authUserInbox[1]->id) // DESC order
                ->where('entities.1.id', $authUserInbox[0]->id)
                ->etc()
        );
    }

    public function test_inbox_loads_the_selected_inbox_record(): void
    {
        $this->actingAs($this->user);
        // authUser is the sender (initiator)
        $inbox = Inbox::factory()->sender($this->user->id)->create();
        $inboxMessages = Message::factory()->inbox($inbox)->sender($this->user->id)->count(2)->create();
        // authUser is the recipient
        $inbox2 = Inbox::factory()->recipient($this->user->id)->create();
        Message::factory()->inbox($inbox2)->sender($inbox2->sender_id)->count(2)->create();

        $response = $this->get(route('inbox.show', ['inbox' => $inbox]));

        $response->assertStatus(200);

        $response->assertJson(
            fn(AssertableJson $json) =>
            $json->has('inbox')
                ->where('inbox.id', $inbox->id)
                ->has('inbox.messages', 2)
                ->where('inbox.messages.0.id', $inboxMessages[0]->id)
                ->etc()
        );
    }

    public function test_inbox_loads_the_selected_inbox_record_where_the_user_is_a_participant_of(): void
    {
        $this->actingAs($this->user);

        $inbox = Inbox::factory()->sender($this->user->id)->create();
        // Random inbox records between other users
        $randomInbox = Inbox::factory()->create();

        $response = $this->get(route('inbox.show', ['inbox' => $inbox]));

        $response->assertStatus(200);

        $response->assertJson(
            fn(AssertableJson $json) =>
            $json->has('inbox')
                ->where('inbox.id', $inbox->id)
                ->etc()
        );
    }

    public function test_inbox_fails_loading_the_selected_inbox_record_when_the_user_is_not_a_participant(): void
    {
        $this->actingAs($this->user);

        Inbox::factory()->sender($this->user->id)->create();
        // Random inbox records between other users
        $randomInbox = Inbox::factory()->create();

        $response = $this->get(route('inbox.show', ['inbox' => $randomInbox]));

        $response->assertStatus(403);
    }

    public function test_inbox_loads_only_the_messages_of_the_selecetd_inbox_record(): void
    {
        $this->actingAs($this->user);
        // authUser is the sender (initiator)
        $inbox1 = Inbox::factory()->sender($this->user->id)->create();
        $inbox1Messages = Message::factory()->inbox($inbox1)->sender($this->user->id)->count(2)->create();
        // authUser is the recipient
        $inbox2 = Inbox::factory()->recipient($this->user->id)->create();
        $inbox2Messages = Message::factory()->inbox($inbox2)->sender($inbox2->sender_id)->count(2)->create();
        // Random inbox records between other users
        $randomInbox = Inbox::factory()->count(2)->create();
        // Messages from these random inbox records (3 each)
        Message::factory()->inbox($randomInbox[0])->sender($randomInbox[0]->sender_id)->count(3)->create();
        Message::factory()->inbox($randomInbox[1])->sender($randomInbox[1]->sender_id)->count(3)->create();

        $this->assertEquals(2, $inbox1Messages->count());
        $this->assertEquals(2, $inbox2Messages->count());

        $response = $this->get(route('inbox.show', ['inbox' => $inbox1]));

        $response->assertStatus(200);

        $response->assertJson(
            fn(AssertableJson $json) =>
            $json->has('inbox')
                ->where('inbox.id', $inbox1->id)
                ->has('inbox.messages', $inbox1Messages->count())
                ->where('inbox.messages.0.id', $inbox1Messages[0]->id) // ASC 
                ->where('inbox.messages.1.id', $inbox1Messages[1]->id)
                ->etc()
        );
    }


    public function test_inbox_sends_messages_successfully_to_inbox_record_where_the_user_is_a_participant_of()
    {
        $this->actingAs($this->user);
        // authUser is the sender (initiator)
        $inbox = Inbox::factory()->sender($this->user->id)->create();
        Message::factory()->inbox($inbox)->sender($this->user->id)->count(2)->create();

        $this->assertDatabaseCount('messages', 2);

        $response = $this->post(route('inbox.messages.store', ['inbox' => $inbox]), [
            'content' => 'Test message',
        ]);

        $response->assertStatus(200);

        $message = $inbox->messages()->where('sender_id', $this->user->id)->latest('id')->first();

        $this->assertEquals($inbox->id, $message->inbox_id);

        $response->assertJson(
            fn(AssertableJson $json) =>
            $json->has('message')
                ->where('message.id', $message->id)
                ->where('message.inbox_id', $inbox->id)
                ->etc()
        );
    }

    public function test_inbox_sending_messages_fail_when_the_user_is_not_a_participant()
    {
        $this->actingAs($this->user);
        // Random Inbox between other users
        $randomInbox = Inbox::factory()->create();
        Message::factory()->inbox($randomInbox)->count(2)->create();

        $this->assertDatabaseCount('messages', 2);

        $response = $this->post(route('inbox.messages.store', ['inbox' => $randomInbox]), [
            'content' => 'May I join?',
        ]);

        $response->assertStatus(403);
    }
}
