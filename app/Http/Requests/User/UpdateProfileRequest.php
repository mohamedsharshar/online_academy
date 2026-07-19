<?php
namespace App\Http\Requests\User;
use Illuminate\Foundation\Http\FormRequest;
class UpdateProfileRequest extends FormRequest {
    public function authorize(): bool { return true; }
    public function rules(): array {
        return [
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string',
            'bio' => 'nullable|string',
            'timezone' => 'required|string',
            'language' => 'required|string',
        ];
    }
}