<?php

namespace Tests\Unit;

use App\Models\Task;
use PHPUnit\Framework\TestCase;

class TaskModelTest extends TestCase
{
    /**
     * Тест что модель Task использует fillable атрибуты
     */
    public function test_task_fillable_attributes()
    {
        $fillable = ['title', 'description', 'status'];

        $task = new Task();
        $this->assertEquals($fillable, $task->getFillable());
    }

    /**
     * Тест что Task имеет timestamps
     */
    public function test_task_has_timestamps()
    {
        $task = new Task();
        $this->assertTrue($task->usesTimestamps());
    }

    /**
     * Тест что Task использует HasFactory
     */
    public function test_task_has_factory()
    {
        $this->assertTrue(method_exists(Task::class, 'factory'));
    }
}

