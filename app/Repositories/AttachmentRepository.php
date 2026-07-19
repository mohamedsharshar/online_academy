<?php

namespace App\Repositories;

use App\Models\Attachment;

class AttachmentRepository
{
    public function getByCourse($courseId)
    {
        return Attachment::where('course_id', $courseId)
            ->orWhereHas('lesson', function($q) use ($courseId) {
                $q->where('course_id', $courseId);
            })->orderBy('sort_order')->get();
    }

    public function findById($id)
    {
        return Attachment::findOrFail($id);
    }

    public function create(array $data)
    {
        return Attachment::create($data);
    }

    public function delete($id)
    {
        return $this->findById($id)->delete();
    }
}