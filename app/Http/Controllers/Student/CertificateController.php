<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Certificate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class CertificateController extends Controller
{
    public function downloadPDF($id)
    {
        $certificate = Certificate::with(['course.teacher', 'student.user'])->findOrFail($id);
        
        $student = auth()->user()->student;
        
        // Ensure the student owns the certificate
        if (!$student || $certificate->student_id !== $student->id) {
            Log::error('Certificate Auth Failed', [
                'cert_student_id' => $certificate->student_id,
                'user_student_id' => $student ? $student->id : null,
            ]);
            abort(403);
        }

        try {
            $data = [
                'certificate' => $certificate,
            ];

            $pdf = \PDF::loadView('student.pdf.certificate', $data, [], [
                'format' => [264, 187],
                'orientation' => 'L',
                'title' => 'Certificate',
                'margin_left' => 0,
                'margin_right' => 0,
                'margin_top' => 0,
                'margin_bottom' => 0,
            ]);

            $filename = 'شهادة-إتمام-' . ($certificate->course->title ?? 'كورس') . '.pdf';

            return $pdf->download($filename);
        } catch (\Throwable $e) {
            Log::error('Certificate PDF Generation Failed', [
                'certificate_id' => $id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            if (request()->ajax() || request()->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'فشل إنشاء ملف PDF. حاول مرة أخرى لاحقاً.',
                ], 500);
            }

            return back()->with('error', 'فشل إنشاء ملف PDF. حاول مرة أخرى لاحقاً.');
        }
    }
}
