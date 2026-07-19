<?php

namespace App\Repositories;

use App\Models\Video;

class VideoRepository
{
    public function getAllByCourse($courseId)
    {
        return Video::where('course_id', $courseId)
                    ->orWhereHas('lesson', function($q) use ($courseId) {
                        $q->where('course_id', $courseId);
                    })->get();
    }

    public function findById($id)
    {
        return Video::findOrFail($id);
    }

    public function create(array $data)
    {
        return Video::create($data);
    }

    public function update($id, array $data)
    {
        $video = $this->findById($id);
        $video->update($data);
        return $video;
    }

    public function delete($id)
    {
        $video = $this->findById($id);
        return $video->delete();
    }
}