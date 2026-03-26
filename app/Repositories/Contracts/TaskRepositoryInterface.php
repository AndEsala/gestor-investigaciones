<?php
namespace App\Repositories\Contracts;

interface TaskRepositoryInterface
{
    public function create(array $data);
    public function update($id, array $data);
    public function delete($id);
}