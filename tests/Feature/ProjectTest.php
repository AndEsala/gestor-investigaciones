<?php

namespace Tests\Feature;

use App\Models\Project;
use App\Models\Task;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class ProjectTest extends TestCase
{
    use RefreshDatabase; // Reseteamos la base de datos después de cada prueba.

    public function test_can_create_a_project(): void 
    {
        $data = [
            'name' => 'Cardiosync Integration',
            'description' => 'Integrate Cardiosync API for real-time heart rate monitoring.',
        ];

        /**
         * Probamos la creación de un proyecto a través de la API. 
         * Enviamos una solicitud POST a /api/projects con los datos del proyecto.
         * Luego verificamos que la respuesta tenga un código de estado 201 (creado).
         * Y que el JSON de respuesta contenga el nombre del proyecto que acabamos de crear.
         *   */
        $response = $this->postJson('/api/projects', $data);
        $response->assertStatus(201)
                 ->assertJsonFragment(['name' => 'Cardiosync Integration']);

        /** 
         * Finalmente, verificamos que el proyecto se haya guardado en la base de datos utilizando assertDatabaseHas.
        */
        $this->assertDatabaseHas('projects', ['name' => 'Cardiosync Integration']);
    }

    public function test_project_requires_a_name_and_return_error(): void 
    {
        $data = [
            /* Omitimos el campo 'name' */
            'description' => 'Integrate Cardiosync API for real-time heart rate monitoring.',
        ];

        /**
         * Probamos que el campo "name" es obligatorio al crear un proyecto. 
         * Enviamos una solicitud POST a /api/projects sin el campo "name".
         * Luego verificamos que la respuesta tenga un código de estado 422 (error de validación).
         * Y que el JSON de respuesta contenga un mensaje de error en español indicando que el nombre es requerido.
         */
        $response = $this->postJson('/api/projects', $data);
        $response->assertStatus(422)
                 ->assertJsonValidationErrors(['name'])
                 ->assertJsonFragment(['El nombre del proyecto es obligatorio.']);
    }

    public function test_can_list_all_projects(): void
    {
        // Creamos 3 proyectos en la base de datos de prueba
        Project::factory()->count(3)->create();

        // Hacemos la petición GET al endpoint
        $response = $this->getJson('/api/projects');

        // Esperamos un status 200 y que la respuesta devuelva los 3 elementos
        $response->assertStatus(200)
                 ->assertJsonCount(3);
    }

    public function test_can_view_a_single_project(): void
    {
        // Creamos un proyecto
        $project = Project::factory()->create([
            'name' => 'Nanopartículas Research'
        ]);

        // Consultamos el endpoint con el ID de ese proyecto
        $response = $this->getJson('/api/projects/' . $project->id);

        // Verificamos status 200 y que devuelva los datos correctos
        $response->assertStatus(200)
                 ->assertJsonFragment(['name' => 'Nanopartículas Research']);
    }

    public function test_returns_404_with_error_if_project_not_found(): void
    {
        // Consultamos un ID que no existe
        $response = $this->getJson('/api/projects/999');

        // Verificamos status 404 y nuestro mensaje en español
        $response->assertStatus(404)
                 ->assertJsonFragment([
                     'message' => 'El proyecto no fue encontrado.'
                 ]);
    }

    public function test_can_update_a_project(): void
    {
        // Creamos un proyecto
        $project = Project::factory()->create([
            'name' => 'Old Project Name'
        ]);

        // Datos para actualizar el proyecto
        $updateData = [
            'name' => 'Updated Project Name',
            'description' => 'Updated description for the project.'
        ];

        // Hacemos la petición PUT al endpoint con los nuevos datos
        $response = $this->putJson('/api/projects/' . $project->id, $updateData);

        // Verificamos status 200 y que el nombre se haya actualizado en la respuesta
        $response->assertStatus(200)
                 ->assertJsonFragment(['name' => 'Updated Project Name']);

        // Verificamos que los cambios se hayan guardado en la base de datos
        $this->assertDatabaseHas('projects', ['id' => $project->id, 'name' => 'Updated Project Name']);
    }

    public function test_can_view_a_single_project_with_its_tasks(): void
    {
        // Creamos un proyecto y le asociamos 2 tareas
        $project = Project::factory()->create([
            'name' => 'Cardiosync Integration'
        ]);

        Task::factory()->count(2)->create([
            'project_id' => $project->id
        ]);

        // Consultamos el endpoint
        $response = $this->getJson('/api/projects/' . $project->id);

        // Verificamos status 200 y que exista el arreglo de 'tasks' con 2 elementos
        $response->assertStatus(200)
                 ->assertJsonFragment(['name' => 'Cardiosync Integration'])
                 ->assertJsonCount(2, 'tasks'); // Verifica que la propiedad 'tasks' tenga 2 elementos
    }

    public function test_can_delete_a_project(): void
    {
        $project = Project::factory()->create();

        $response = $this->deleteJson('/api/projects/' . $project->id);

        // 204 No Content es el estándar correcto cuando se elimina exitosamente
        $response->assertStatus(204); 
        $this->assertDatabaseMissing('projects', ['id' => $project->id]);
    }

    public function test_returns_error_in_if_project_not_found_on_delete(): void
    {
        $response = $this->deleteJson('/api/projects/999');

        $response->assertStatus(404)
                 ->assertJsonFragment(['message' => 'El proyecto no fue encontrado.']);
    }
}
