<?php

namespace Tests\Feature;

use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;
use App\Models\User;
use App\Models\Feedback;
use Illuminate\Foundation\Testing\RefreshDatabase;

class FeedbackControllerTest extends TestCase
{
    use RefreshDatabase;

    protected $user;

    protected function setUp(): void
    {
        parent::setUp();

        $this->user = User::factory()->create([
            'role_id' => 1, // admin
        ]);
    }

    #[Test]
    public function test_index_returns_feedback_list()
    {
        Feedback::factory()->count(3)->create([
            'user_id' => $this->user->id,
        ]);

        $response = $this->authGet('/api/admin/feedbacks');

        $response->assertStatus(200)
            ->assertJsonStructure([
                'status',
                'message',
                'data' => [
                    '*' => ['id','user_id','type','message','related_reservation_id','status']
                ]
            ]);
    }

    #[Test]
    public function test_store_creates_feedback()
    {
        $payload = [
            'type' => 'suggestion',
            'message' => 'Tambah AC!',
        ];

        $response = $this->authPost('/api/admin/feedbacks', $payload);

        $response->assertStatus(201);
        $this->assertDatabaseHas('feedbacks', ['message' => 'Tambah AC!']);
    }

    #[Test]
    public function test_update_feedback_status()
    {
        $feedback = Feedback::factory()->create(['status' => 'new']);

        $payload = ['status' => 'resolved'];

        $response = $this->authPut("/api/admin/feedbacks/{$feedback->id}", $payload);

        $response->assertStatus(200);
        $this->assertDatabaseHas('feedbacks', ['id' => $feedback->id, 'status' => 'resolved']);
    }

    #[Test]
    public function test_delete_feedback()
    {
        $feedback = Feedback::factory()->create();

        $response = $this->authDelete("/api/admin/feedbacks/{$feedback->id}");

        $response->assertStatus(200);
        $this->assertSoftDeleted('feedbacks', ['id' => $feedback->id]);
    }

    #[Test]
    public function test_show_feedback()
    {
        $feedback = Feedback::factory()->create();

        $response = $this->authGet("/api/admin/feedbacks/{$feedback->id}");

        $response->assertStatus(200)
            ->assertJson(['data' => ['id' => $feedback->id]]);
    }
}
