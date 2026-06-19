<?php

namespace Tests\Feature;

use App\Models\Organisation;
use App\Models\Review;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReviewControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_get_reviews(): void
    {
        $user = User::factory()->create();

        $organisation = Organisation::factory()->create([
            'user_id' => $user->id,
        ]);

        Review::factory()->count(5)->create([
            'organisation_id' => $organisation->id,
        ]);

        $response = $this
            ->actingAs($user)
            ->getJson(
                "/api/organisations/{$organisation->id}/reviews"
            );

        $response
            ->assertOk()
            ->assertJsonCount(5, 'data');
    }

    public function test_user_cannot_view_foreign_reviews(): void
    {
        $owner = User::factory()->create();

        $anotherUser = User::factory()->create();

        $organisation = Organisation::factory()->create([
            'user_id' => $owner->id,
        ]);

        $response = $this
            ->actingAs($anotherUser)
            ->getJson(
                "/api/organisations/{$organisation->id}/reviews"
            );

        $response->assertForbidden();
    }
}