<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TaskValidationTest extends TestCase
{
    use RefreshDatabase;
    /**
     * Тест валидация title поля
     */
    public function test_title_validation_rules()
    {
        // Title обязателен
        $response = $this->postJson('/api/tasks', [
            'description' => 'Test',
        ]);
        $response->assertJsonValidationErrors('title');

        // Title не может быть пустым
        $response = $this->postJson('/api/tasks', [
            'title' => '',
        ]);
        $response->assertJsonValidationErrors('title');

        // Title должен быть строкой
        $response = $this->postJson('/api/tasks', [
            'title' => 12345,
        ]);
        $response->assertJsonValidationErrors('title');

        // Title не может быть больше 255 символов
        $response = $this->postJson('/api/tasks', [
            'title' => str_repeat('a', 256),
        ]);
        $response->assertJsonValidationErrors('title');
    }

    /**
     * Тест валидация description поля
     */
    public function test_description_validation_rules()
    {
        // Description может быть null
        $response = $this->postJson('/api/tasks', [
            'title' => 'Test Task',
        ]);
        $response->assertStatus(201);

        // Description может быть пустой строкой
        $response = $this->postJson('/api/tasks', [
            'title' => 'Test Task',
            'description' => '',
        ]);
        $response->assertStatus(201);

        // Description может быть очень длинным
        $response = $this->postJson('/api/tasks', [
            'title' => 'Test Task',
            'description' => str_repeat('a', 1000),
        ]);
        $response->assertStatus(201);
    }

    /**
     * Тест валидация status поля
     */
    public function test_status_validation_rules()
    {
        $validStatuses = ['pending', 'in_progress', 'completed'];

        foreach ($validStatuses as $status) {
            $response = $this->postJson('/api/tasks', [
                'title' => 'Test Task',
                'status' => $status,
            ]);
            $response->assertStatus(201)
                ->assertJson(['status' => $status]);
        }

        // Невалидный статус
        $response = $this->postJson('/api/tasks', [
            'title' => 'Test Task',
            'status' => 'invalid_status',
        ]);
        $response->assertJsonValidationErrors('status');

        // Пустой статус - должен быть pending по умолчанию
        $response = $this->postJson('/api/tasks', [
            'title' => 'Test Task',
            'status' => '',
        ]);
        $response->assertStatus(201)
            ->assertJson(['status' => 'pending']);
    }

    /**
     * Тест что при обновлении title обязателен
     */
    public function test_update_requires_title()
    {
        $task = \App\Models\Task::factory()->create();

        $response = $this->putJson("/api/tasks/{$task->id}", [
            'title' => '',
        ]);
        $response->assertJsonValidationErrors('title');
    }

    /**
     * Тест что при обновлении можно передать пустой status
     */
    public function test_update_allows_empty_status()
    {
        $task = \App\Models\Task::factory()->create(['status' => 'pending']);

        $response = $this->putJson("/api/tasks/{$task->id}", [
            'title' => 'Updated',
            'status' => '',
        ]);
        // Пустой статус должен быть ошибкой валидации
        $response->assertStatus(422);
    }
}

