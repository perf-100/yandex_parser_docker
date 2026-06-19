<?php

namespace Tests\Feature;

use App\Jobs\ParseOrganisationJob;
use App\Models\Organisation;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;
use Tests\TestCase;

class OrganisationControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_get_own_organisations(): void
    {
        $user = User::factory()->create();

        Organisation::factory()->count(3)->create([
            'user_id' => $user->id,
        ]);

        $response = $this
            ->actingAs($user)
            ->getJson('/api/organisations');

        $response
            ->assertOk()
            ->assertJsonCount(3, 'data');
    }

    public function test_user_can_create_organisation(): void
    {
        Queue::fake();

        $user = User::factory()->create();

        $response = $this
            ->actingAs($user)
            ->postJson('/api/organisations', [
                'name' => 'Test',
                'yandex_url' => 'https://yandex.ru/maps/org/test/123/reviews',
            ]);

        $response
            ->assertCreated()
            ->assertJson([
                'message' => 'Организация добавлена',
            ]);

        $this->assertDatabaseHas('organisations', [
            'name' => 'Test',
            'user_id' => $user->id,
        ]);

        Queue::assertPushed(ParseOrganisationJob::class);
    }

    public function test_validation_error_when_url_invalid(): void
    {
        $user = User::factory()->create();

        $response = $this
            ->actingAs($user)
            ->postJson('/api/organisations', [
                'name' => 'Test',
                'yandex_url' => 'test.ru',
            ]);

        $response->assertStatus(422);
    }

    public function test_user_can_delete_organisation(): void
    {
        $user = User::factory()->create();

        $organisation = Organisation::factory()->create([
            'user_id' => $user->id,
        ]);

        $response = $this
            ->actingAs($user)
            ->deleteJson("/api/organisations/{$organisation->id}");

        $response->assertNoContent();

        $this->assertDatabaseMissing('organisations', [
            'id' => $organisation->id,
        ]);
    }

    public function test_parse_dispatches_job(): void
    {
        Queue::fake();

        $user = User::factory()->create();

        $organisation = Organisation::factory()->create([
            'user_id' => $user->id,
        ]);

        $response = $this
            ->actingAs($user)
            ->postJson("/api/organisations/{$organisation->id}/parse");

        $response->assertOk();

        Queue::assertPushed(ParseOrganisationJob::class);
    }
}