<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateProgressRequest extends FormRequest
{
    /**
     * Authorization is handled by the 'student' middleware + route-level guards.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Validation rules for saving video playback progress.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'lesson_id' => ['required', 'integer', 'exists:lessons,id'],
            'current_position' => ['required', 'numeric', 'min:0'],
            'video_duration' => ['required', 'numeric', 'min:1'],
        ];
    }

    /**
     * Custom validation messages (Arabic).
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'lesson_id.required' => 'معرف الدرس مطلوب.',
            'lesson_id.exists' => 'الدرس غير موجود.',
            'current_position.required' => 'موضع التشغيل مطلوب.',
            'current_position.numeric' => 'موضع التشغيل يجب أن يكون رقمًا.',
            'current_position.min' => 'موضع التشغيل لا يمكن أن يكون سالبًا.',
            'video_duration.required' => 'مدة الفيديو مطلوبة.',
            'video_duration.numeric' => 'مدة الفيديو يجب أن تكون رقمًا.',
            'video_duration.min' => 'مدة الفيديو يجب أن تكون أكبر من صفر.',
        ];
    }
}
