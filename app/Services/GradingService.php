<?php

namespace App\Services;

use App\Models\AssignmentSubmission;

class GradingService
{
    public function gradeSubmission(AssignmentSubmission $submission, $grade, $feedback, $privateFeedback = false)
    {
        $passingGrade = $submission->assignment->passing_grade ?? 50;
        
        $submission->update([
            'grade' => $grade,
            'feedback' => $feedback,
            'private_feedback' => $privateFeedback,
            'submission_status' => 'graded',
            'pass_fail_status' => $grade >= $passingGrade ? 'passed' : 'failed',
        ]);
        
        return $submission;
    }
}