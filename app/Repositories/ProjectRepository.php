<?php

namespace App\Repositories;

use App\Models\Project;
use App\Repositories\Contracts\ProjectRepositoryInterface;

class ProjectRepository implements ProjectRepositoryInterface
{
    public function create(array $data): Project
    {
        // Solo interactúa con el modelo, nada de lógica de negocio aquí
        return Project::create($data);
    }

    public function getAll()
    {
        // Usamos latest() para traer los más recientes primero
        return Project::latest()->get(); 
    }

    public function findById($id)
    {
        return Project::with('tasks')->find($id);
    }

    public function update($id, array $data)
    {
        $project = Project::find($id);
        
        if ($project) {
            $project->update($data);
            return $project;
        }
        
        return null;
    }

    public function delete($id)
    {
        $record = Project::find($id);
        if ($record) {
            return $record->delete();
        }
        return false;
    }
}