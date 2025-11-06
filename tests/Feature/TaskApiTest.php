<?php

namespace Tests\Feature;

use App\Models\Task;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TaskApiTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Тест получения всех задач
     */
    public function test_get_all_tasks()
    {
        Task::factory()->count(3)->create();

        $response = $this->getJson('/api/tasks');

        $response->assertStatus(200)
            ->assertJsonCount(3);
    }

    /**
     * Тест получения пустого списка задач
     */
    public function test_get_empty_tasks_list()
    {
        $response = $this->getJson('/api/tasks');

        $response->assertStatus(200)
            ->assertJsonCount(0)
            ->assertJson([]);
    }

    /**
     * Тест создания новой задачи
     */
    public function test_create_task()
    {
        $taskData = [
            'title' => 'Новая задача',
            'description' => 'Описание задачи',
            'status' => 'pending',
        ];

        $response = $this->postJson('/api/tasks', $taskData);

        $response->assertStatus(201)
            ->assertJson($taskData)
            ->assertJsonStructure([
                'id',
                'title',
                'description',
                'status',
                'created_at',
                'updated_at',
            ]);

        $this->assertDatabaseHas('tasks', $taskData);
    }

    /**
     * Тест создания задачи с минимальными данными
     */
    public function test_create_task_with_minimal_data()
    {
        $taskData = [
            'title' => 'Простая задача',
        ];

        $response = $this->postJson('/api/tasks', $taskData);

        $response->assertStatus(201)
            ->assertJson([
                'title' => 'Простая задача',
                'status' => 'pending',
            ]);
    }

    /**
     * Тест создания задачи без title (должно быть ошибка)
     */
    public function test_create_task_without_title()
    {
        $taskData = [
            'description' => 'Описание без заголовка',
        ];

        $response = $this->postJson('/api/tasks', $taskData);

        $response->assertStatus(422)
            ->assertJsonValidationErrors('title');
    }

    /**
     * Тест создания задачи с пустым title
     */
    public function test_create_task_with_empty_title()
    {
        $taskData = [
            'title' => '',
            'description' => 'Описание',
        ];

        $response = $this->postJson('/api/tasks', $taskData);

        $response->assertStatus(422)
            ->assertJsonValidationErrors('title');
    }

    /**
     * Тест создания задачи с невалидным статусом
     */
    public function test_create_task_with_invalid_status()
    {
        $taskData = [
            'title' => 'Задача',
            'status' => 'invalid_status',
        ];

        $response = $this->postJson('/api/tasks', $taskData);

        $response->assertStatus(422)
            ->assertJsonValidationErrors('status');
    }

    /**
     * Тест получения одной задачи по ID
     */
    public function test_get_single_task()
    {
        $task = Task::factory()->create([
            'title' => 'Тестовая задача',
            'status' => 'pending',
        ]);

        $response = $this->getJson("/api/tasks/{$task->id}");

        $response->assertStatus(200)
            ->assertJson([
                'id' => $task->id,
                'title' => 'Тестовая задача',
                'status' => 'pending',
            ]);
    }

    /**
     * Тест получения несуществующей задачи
     */
    public function test_get_nonexistent_task()
    {
        $response = $this->getJson('/api/tasks/999');

        $response->assertStatus(404);
    }

    /**
     * Тест обновления задачи
     */
    public function test_update_task()
    {
        $task = Task::factory()->create([
            'title' => 'Старое название',
            'status' => 'pending',
        ]);

        $updatedData = [
            'title' => 'Новое название',
            'status' => 'completed',
        ];

        $response = $this->putJson("/api/tasks/{$task->id}", $updatedData);

        $response->assertStatus(200)
            ->assertJson($updatedData);

        $this->assertDatabaseHas('tasks', [
            'id' => $task->id,
            'title' => 'Новое название',
            'status' => 'completed',
        ]);
    }

    /**
     * Тест частичного обновления задачи
     */
    public function test_partial_update_task()
    {
        $task = Task::factory()->create([
            'title' => 'Название',
            'description' => 'Старое описание',
            'status' => 'pending',
        ]);

        $updatedData = [
            'description' => 'Новое описание',
        ];

        $response = $this->putJson("/api/tasks/{$task->id}", $updatedData);

        $response->assertStatus(200)
            ->assertJson([
                'title' => 'Название',
                'description' => 'Новое описание',
                'status' => 'pending',
            ]);
    }

    /**
     * Тест обновления статуса задачи
     */
    public function test_update_task_status()
    {
        $task = Task::factory()->create(['status' => 'pending']);

        $response = $this->putJson("/api/tasks/{$task->id}", [
            'status' => 'in_progress',
        ]);

        $response->assertStatus(200)
            ->assertJson(['status' => 'in_progress']);
    }

    /**
     * Тест обновления с невалидным статусом
     */
    public function test_update_task_with_invalid_status()
    {
        $task = Task::factory()->create();

        $response = $this->putJson("/api/tasks/{$task->id}", [
            'status' => 'invalid',
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors('status');
    }

    /**
     * Тест обновления несуществующей задачи
     */
    public function test_update_nonexistent_task()
    {
        $response = $this->putJson('/api/tasks/999', [
            'title' => 'Новое название',
        ]);

        $response->assertStatus(404);
    }

    /**
     * Тест удаления задачи
     */
    public function test_delete_task()
    {
        $task = Task::factory()->create();

        $response = $this->deleteJson("/api/tasks/{$task->id}");

        $response->assertStatus(204);

        $this->assertDatabaseMissing('tasks', ['id' => $task->id]);
    }

    /**
     * Тест удаления несуществующей задачи
     */
    public function test_delete_nonexistent_task()
    {
        $response = $this->deleteJson('/api/tasks/999');

        $response->assertStatus(404);
    }

    /**
     * Тест что после удаления задачи она не появляется в списке
     */
    public function test_deleted_task_not_in_list()
    {
        $task1 = Task::factory()->create();
        $task2 = Task::factory()->create();

        $this->deleteJson("/api/tasks/{$task1->id}");

        $response = $this->getJson('/api/tasks');

        $response->assertStatus(200)
            ->assertJsonCount(1)
            ->assertJson([
                [
                    'id' => $task2->id,
                ],
            ]);
    }

    /**
     * Тест создания множество задач с разными статусами
     */
    public function test_create_multiple_tasks_with_different_statuses()
    {
        $statuses = ['pending', 'in_progress', 'completed'];

        foreach ($statuses as $status) {
            $response = $this->postJson('/api/tasks', [
                'title' => "Задача со статусом {$status}",
                'status' => $status,
            ]);

            $response->assertStatus(201)
                ->assertJson(['status' => $status]);
        }

        $response = $this->getJson('/api/tasks');
        $response->assertStatus(200)->assertJsonCount(3);
    }

    /**
     * Тест структуры ответа при получении списка задач
     */
    public function test_task_list_json_structure()
    {
        Task::factory()->create();

        $response = $this->getJson('/api/tasks');

        $response->assertStatus(200)
            ->assertJsonStructure([
                '*' => [
                    'id',
                    'title',
                    'description',
                    'status',
                    'created_at',
                    'updated_at',
                ],
            ]);
    }

    /**
     * Тест что title есть обязательное поле при обновлении
     */
    public function test_update_task_title_required()
    {
        $task = Task::factory()->create(['title' => 'Оригинальное название']);

        $response = $this->putJson("/api/tasks/{$task->id}", [
            'title' => '',
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors('title');

        // Проверяем что название не изменилось
        $this->assertDatabaseHas('tasks', [
            'id' => $task->id,
            'title' => 'Оригинальное название',
        ]);
    }
}

