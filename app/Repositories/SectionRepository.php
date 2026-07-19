<?php

namespace App\Repositories;

use App\Models\CourseSection;

class SectionRepository
{
    public function getAllByCourse($courseId)
    {
        return CourseSection::with('lessons')->where('course_id', $courseId)->orderBy('sort_order')->get();
    }

    public function findById($id)
    {
        return CourseSection::findOrFail($id);
    }

    public function create(array $data)
    {
        return CourseSection::create($data);
    }

    public function update($id, array $data)
    {
        $section = $this->findById($id);
        $section->update($data);
        return $section;
    }

    public function delete($id)
    {
        $section = $this->findById($id);
        return $section->delete();
    }
}