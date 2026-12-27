<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Task;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class TaskApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_update_own_task(): void
    {
        $user = User::factory()->create();

        $task = Task::factory()->create([
            'user_id' => $user->id,
        ]);

        Sanctum::actingAs($user);

        $this->putJson("/api/tasks/{$task->id}", [
            'title' => 'Updated Task',
            'description' => 'Updated description',
            'is_completed' => true,
        ])->assertSuccessful();

        $this->assertDatabaseHas('tasks', [
            'id' => $task->id,
            'title' => 'Updated Task',
            'is_completed' => true,
        ]);
    }

    public function test_user_cannot_access_another_users_task(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();

        $task = Task::factory()->create([
            'user_id' => $owner->id,
        ]);

        Sanctum::actingAs($other);

        $responses = [
            $this->getJson("/api/tasks/{$task->id}"),
            $this->putJson("/api/tasks/{$task->id}", [
                'title' => 'Unauthorized update',
                'description' => 'Test',
                'is_completed' => true,
            ]),
            $this->deleteJson("/api/tasks/{$task->id}"),
        ];

        foreach ($responses as $response) {
            $this->assertContains(
                $response->status(), [403, 404]
            );
        }

        $this->assertDatabaseHas('tasks', [
            'id' => $task->id,
            'title' => $task->title,
        ]);
    }
}