<?php

namespace App\Repositories;

use App\Models\Lesson;

class LessonRepository
{
    public function getAllByCourse($courseId)
    {
        return Lesson::where('course_id', $courseId)->orderBy('sort_order')->get();
    }

    public function findById($id)
    {
        return Lesson::findOrFail($id);
    }

    public function create(array $data)
    {
        return Lesson::create($data);
    }

    public function update($id, array $data)
    {
        $lesson = $this->findById($id);
        $lesson->update($data);
        return $lesson;
    }

    public function delete($id)
    {
        $lesson = $this->findById($id);
        return $lesson->delete();
    }

    public function updateSortOrder($id, $sortOrder, $sectionId = null)
    {
        $lesson = $this->findById($id);
        $lesson->sort_order = $sortOrder;
        if ($sectionId) {
            $lesson->section_id = $sectionId;
        }
        $lesson->save();
        return $lesson;
    }
}