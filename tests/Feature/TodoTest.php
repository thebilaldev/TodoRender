<?php

namespace Tests\Feature;

use App\Models\Todo;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TodoTest extends TestCase
{
    use RefreshDatabase;

    public function test_todos_are_saved_and_updated_in_the_database(): void
    {
        $createResponse = $this->postJson('/todos', [
            'text' => 'Save this in database',
        ]);

        $createResponse->assertCreated()
            ->assertJson([
                'text' => 'Save this in database',
                'done' => false,
            ]);

        $todo = Todo::first();

        $this->assertDatabaseHas('todos', [
            'id' => $todo->id,
            'text' => 'Save this in database',
            'done' => false,
        ]);

        $this->patchJson("/todos/{$todo->id}", [
            'done' => true,
        ])->assertOk()
            ->assertJson([
                'done' => true,
            ]);

        $this->assertDatabaseHas('todos', [
            'id' => $todo->id,
            'done' => true,
        ]);

        $this->deleteJson('/todos-completed')->assertOk();

        $this->assertDatabaseMissing('todos', [
            'id' => $todo->id,
        ]);
    }

    public function test_todos_can_be_deleted(): void
    {
        $todo = Todo::create([
            'text' => 'Delete me',
        ]);

        $this->deleteJson("/todos/{$todo->id}")->assertOk();

        $this->assertDatabaseMissing('todos', [
            'id' => $todo->id,
        ]);
    }
}
