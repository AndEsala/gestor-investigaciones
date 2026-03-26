<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\Project;
use App\Models\Task;

class TaskTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_create_a_task_for_a_project(): void
    {
        // Necesitamos un proyecto existente
        $project = Project::factory()->create();

        $data = [
            'project_id' => $project->id,
            'title' => 'Configurar base de datos',
            'is_completed' => false
        ];

        // 2. Acción: Hacemos el POST
        $response = $this->postJson('/api/tasks', $data);

        // 3. Afirmación
        $response->assertStatus(201)
                 ->assertJsonFragment(['title' => 'Configurar base de datos']);
                 
        $this->assertDatabaseHas('tasks', [
            'title' => 'Configurar base de datos',
            'project_id' => $project->id
        ]);
    }

    public function test_task_requires_valid_project_and_title_with_spanish_errors(): void
    {
        $data = [
            'project_id' => 999, // Un ID que no existe
        ];

        $response = $this->postJson('/api/tasks', $data);

        $response->assertStatus(422)
                 ->assertJsonValidationErrors(['project_id', 'title'])
                 ->assertJsonFragment([
                     'project_id' => ['El proyecto seleccionado no es válido.'],
                     'title' => ['El título de la tarea es obligatorio.']
                 ]);
    }

    public function test_can_update_task_status(): void
    {
        // Creamos un proyecto y una tarea incompleta
        $project = Project::factory()->create();
        $task = Task::factory()->create([
            'project_id' => $project->id,
            'is_completed' => false
        ]);

        // Hacemos la petición PATCH para cambiar el estado a true
        $response = $this->patchJson('/api/tasks/' . $task->id, [
            'is_completed' => true
        ]);

        $response->assertStatus(200)
                 ->assertJsonFragment(['is_completed' => true]);

        $this->assertDatabaseHas('tasks', [
            'id' => $task->id,
            'is_completed' => true
        ]);
    }

    public function test_returns_error_in_spanish_if_task_not_found_on_update(): void
    {
        $response = $this->patchJson('/api/tasks/999', [
            'is_completed' => true
        ]);

        $response->assertStatus(404)
                 ->assertJsonFragment([
                     'message' => 'La tarea no fue encontrada.'
                 ]);
    }

    public function test_can_delete_a_task(): void
    {
        $project = Project::factory()->create();
        $task = Task::factory()->create(['project_id' => $project->id]);

        $response = $this->deleteJson('/api/tasks/' . $task->id);

        $response->assertStatus(204);
        $this->assertDatabaseMissing('tasks', ['id' => $task->id]);
    }

    public function test_returns_error_in_spanish_if_task_not_found_on_delete(): void
    {
        $response = $this->deleteJson('/api/tasks/999');

        $response->assertStatus(404)
                 ->assertJsonFragment(['message' => 'La tarea no fue encontrada.']);
    }
}