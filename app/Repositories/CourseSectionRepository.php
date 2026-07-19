<?php

namespace App\Repositories;

use App\Models\CourseSection;
use App\Repositories\Interfaces\CourseSectionRepositoryInterface;

class CourseSectionRepository implements CourseSectionRepositoryInterface
{
    public function all()
    {
        return CourseSection::all();
    }

    public function find($id)
    {
        return CourseSection::findOrFail($id);
    }

    public function create(array $data)
    {
        return CourseSection::create($data);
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