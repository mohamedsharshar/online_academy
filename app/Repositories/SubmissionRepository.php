<?php

namespace App\Repositories;

use App\Models\AssignmentSubmission;

class SubmissionRepository
{
    public function getSubmissionsForAssignment($assignmentId)
    {
        return AssignmentSubmission::where('assignment_id', $assignmentId)->get();
    }
}