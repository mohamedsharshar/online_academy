<?php

namespace App\Livewire\Student;

use App\Models\Certificate;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class CertificatesList extends Component
{
    public function render()
    {
        $student = Auth::user()->student;
        
        $certificates = [];
        if ($student) {
            $certificates = Certificate::where('student_id', $student->id)
                ->with(['course.teacher'])
                ->orderBy('created_at', 'desc')
                ->get();
        }

        return view('livewire.student.certificates-list', [
            'certificates' => $certificates,
            'latestCertificate' => collect($certificates)->first()
        ])->layout('layouts.student');
    }
}
