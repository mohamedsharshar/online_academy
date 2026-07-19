<?php

namespace App\Repositories;

use App\Models\Grade;
use App\Repositories\Interfaces\GradeRepositoryInterface;

class GradeRepository implements GradeRepositoryInterface
{
    public function all()
    {
        return Grade::all();
    }

    public function find($id)
    {
        return Grade::findOrFail($id);
    }

    public function create(array $data)
    {
        return Grade::create($data);
    }

    public function update($id, array $data)
    {
        $model = $this->find($id);
        $model->update($data);
        return $model;
    }

    public function delete($id)
    {
        return $this->find($id)->delete();
    }
}