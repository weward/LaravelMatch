<?php

namespace Tests\Feature;

use App\Enums\ProfileFilterOptions;
use App\Models\Inbox;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Testing\Fluent\AssertableJson;
use Inertia\Testing\AssertableInertia as Assert;
use Override;
use Tests\TestCase;

class ProfilesTest extends TestCase
{
    use RefreshDatabase;

    protected $user;

    #[Override]
    public function setUp(): void
    {
        parent::setUp();

        $this->user = User::factory()->create();
    }

    public function test_profiles_index_screen_can_be_rendered(): void
    {
        $response = $this->get(route('profiles.index'));

        $response->assertStatus(302);
    }

    public function test_profiles_index_page_is_loading_the_data(): void
    {
        $this->actingAs($this->user);

        $users = User::factory()->count(3)->create();

        $response = $this->get(route('profiles.index'));

        $response->assertStatus(200);

        $response->assertInertia(
            fn(Assert $page) =>
            $page->component('profiles/Index')
                ->has('filterParams')
                ->has('filterOptions')
                ->loadDeferredProps(
                    fn(Assert $reload) => $reload
                        ->has('users.data', $users->count() > ProfileFilterOptions::perPage() ?  ProfileFilterOptions::perPage() : $users->count()) // Assert it loads in second request
                        ->etc()
                )
                ->etc()
        );
    }

    public function test_profiles_index_page_is_returning_the_filtered_data(): void
    {
        $this->actingAs($this->user);

        $createCount = 3;
        $users = User::factory()->count($createCount)->create();

        $this->assertDatabaseCount('users', 4);

        $filterParams = [
            'per_page' => 4,
            'age' => [18, 100],
        ];

        $response = $this->get(route('profiles.index', $filterParams));

        $response->assertStatus(200);

        $response->assertInertia(
            fn(Assert $page) =>
            $page->component('profiles/Index')
                ->has('filterParams')
                ->has('filterOptions')
                ->loadDeferredProps(
                    fn(Assert $reload) => $reload
                        ->has('users.data', $createCount)
                        ->has('users.data', $users->count() > ProfileFilterOptions::perPage() ?  ProfileFilterOptions::perPage() : $users->count()) // Assert it loads in second request
                        ->etc()
                )
                ->etc()
        );
    }

    public function test_profiles_index_page_is_returning_the_filtered_data_excluding_the_auth_user(): void
    {
        $this->actingAs($this->user);

        $this->assertDatabaseCount('users', 1);

        $filterParams = [
            'per_page' => 4,
            'age' => [18, 100],
        ];

        $response = $this->get(route('profiles.index', $filterParams));

        $response->assertStatus(200);

        $response->assertInertia(
            fn(Assert $page) =>
            $page->component('profiles/Index')
                ->has('filterParams')
                ->has('filterOptions')
                ->loadDeferredProps(
                    fn(Assert $reload) => $reload
                        ->has('users.data', 0)
                        ->etc()
                )
                ->etc()
        );
    }

    public function test_profiles_index_page_is_returning_the_data_filtered_by_age(): void
    {
        $this->actingAs($this->user);

        $createCount = 10;

        $users = User::factory()->count($createCount)->create();
        $this->assertDatabaseCount('users', $createCount + 1); // + 1 auth user

        $users->load(['profile']);
        // Update eeach user's profile age to 100
        $users->each(fn($user) => $user->profile->update(['age' => 100]));
        $age = 25;
        $targetCount = 5;
        $users->take($targetCount)->each(fn($user) => $user->profile->update(['age' => $age]));

        $filterParams = [
            'per_page' => 4,
            'age' => [20, 25],
        ];

        $response = $this->get(route('profiles.index', $filterParams));

        $response->assertStatus(200);

        $response->assertInertia(
            fn(Assert $page) =>
            $page->component('profiles/Index')
                ->has('filterParams')
                ->has('filterOptions')
                ->loadDeferredProps(
                    fn(Assert $reload) => $reload
                        ->has('users.data', $filterParams['per_page'])
                        ->where('users.data.0.profile.age', $age)
                        ->where('users.data.1.profile.age', $age)
                        ->where('users.data.2.profile.age', $age)
                        ->where('users.data.3.profile.age', $age)
                        ->missing('users.data.4.profile.age')
                        ->etc()
                )
                ->etc()
        );
    }

    public function test_profiles_index_page_is_returning_the_data_with_per_page_filter_applied(): void
    {
        $this->actingAs($this->user);

        $createCount = 10;
        $age = 25;

        $users = User::factory()->count($createCount)->create();

        $this->assertDatabaseCount('users', $createCount + 1); // + 1 auth user

        $users->load(['profile']);
        // Update eeach user's profile age to $age
        $users->each(fn($user) => $user->profile->update(['age' => $age]));

        $filterParams = [
            'per_page' => 4,
            'age' => [20, 25],
        ];

        $response = $this->get(route('profiles.index', $filterParams));

        $response->assertStatus(200);

        $response->assertInertia(
            fn(Assert $page) =>
            $page->component('profiles/Index')
                ->has('filterParams')
                ->has('filterOptions')
                ->loadDeferredProps(
                    fn(Assert $reload) => $reload
                        ->has('users.data', $filterParams['per_page'])
                        ->where('users.total', $createCount)
                        ->where('users.data.0.profile.age', $age)
                        ->where('users.data.1.profile.age', $age)
                        ->where('users.data.2.profile.age', $age)
                        ->etc()
                )
                ->etc()
        );
    }

    public function test_profiles_show_screen_can_be_rendered(): void
    {
        $this->actingAs($this->user);

        $targetUser = User::factory()->create();
        $response = $this->get(route('profiles.show', ['user' => $targetUser]));

        $response->assertStatus(200);
    }

    public function test_profiles_show_screen_is_loading_the_data(): void
    {
        $this->actingAs($this->user);

        $targetUser = User::factory()->create();

        $response = $this->get(route('profiles.show', ['user' => $targetUser]));

        $response->assertStatus(200);

        $response->assertInertia(
            fn(Assert $page) =>
            $page->has('user')
                ->etc()


        );
    }

    public function test_profiles_users_can_send_messages_to_the_profile_owner()
    {
        $this->actingAs($this->user);

        $targetUser = User::factory()->create();
        $inbox = Inbox::create([
            'sender_id' => $this->user->id,
            'recipient_id' => $targetUser->id,
        ]);

        $content = "This is a test message.";

        $response = $this->post(route('inbox.messages.store', ['inbox' => $inbox]), [
            'content' => $content
        ]);

        $response->assertStatus(200);

        $message = $inbox->messages()->first();

        $response->assertJson(
            fn(AssertableJson $json) =>
            $json->has('message')
                ->where('message.id', $message->id)
                ->where('message.content', $content)
                ->etc()
        );
    }

    public function test_profiles_user_is_not_able_to_send_a_message_when_blank()
    {
        $this->actingAs($this->user);

        $targetUser = User::factory()->create();
        $inbox = Inbox::create([
            'sender_id' => $this->user->id,
            'recipient_id' => $targetUser->id,
        ]);

        $content = "";

        $response = $this->post(route('inbox.messages.store', ['inbox' => $inbox]), [
            'content' => $content
        ]);

        $response->assertStatus(422);

        $response->assertInvalid(['content']);

        $this->assertDatabaseEmpty('messages');
    }
}
