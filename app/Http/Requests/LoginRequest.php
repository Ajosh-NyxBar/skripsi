<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Login Request Validation
 * K19-K25: Server-side input validation
 */
class LoginRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true; // Login accessible to all
    }

    /**
     * Get the validation rules that apply to the request.
     * K19, K21: Positive validation rules
     */
    public function rules(): array
    {
        return [
            // K21: Validate email format
            'email' => [
                'required',
                'string',
                'email', // K21: Standard email validation
                'max:255',
            ],
            // K1, K6: Password validation
            'password' => [
                'required',
                'string',
                'min:8', // K6: Minimum password length
                'max:255',
            ],
            // K8: Remember me option (optional, no strict validation needed)
            'remember' => [
                'nullable',
                'in:on,1,true',
            ],
        ];
    }

    /**
     * K30: Custom error messages
     */
    public function messages(): array
    {
        return [
            'email.required' => 'Email harus diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.max' => 'Email maksimal 255 karakter.',
            'password.required' => 'Password harus diisi.',
            'password.min' => 'Password minimal 8 karakter.',
            'password.max' => 'Password maksimal 255 karakter.',
        ];
    }

    /**
     * K22, K24: Sanitize input data
     */
    protected function prepareForValidation(): void
    {
        if ($this->has('email')) {
            // K22, K24: Filter and sanitize email
            $email = trim($this->email);
            $email = strip_tags($email);
            
            $this->merge([
                'email' => $email,
            ]);
        }
    }
}

