<?php
namespace App\Repositories;

use App\Models\Task;
use App\Repositories\Contracts\TaskRepositoryInterface;

class TaskRepository implements TaskRepositoryInterface
{
    public function create(array $data): Task
    {
        return Task::create($data);
    }

    public function update($id, array $data)
    {
        $task = Task::find($id);
        
        if ($task) {
            $task->update($data);
            return $task;
        }
        
        return null;
    }

    public function delete($id)
    {
        $record = Task::find($id);
        if ($record) {
            return $record->delete();
        }

        return false;
    }
}