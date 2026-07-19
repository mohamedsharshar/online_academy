<?php

namespace App\Repositories;

use App\Models\Assignment;

class AssignmentRepository
{
    public function getTeacherAssignments($teacherId)
    {
        return Assignment::where('teacher_id', $teacherId)->get();
    }
}