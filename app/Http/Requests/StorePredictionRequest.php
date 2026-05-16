<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class StorePredictionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // Handled by auth middleware
    }

    public function rules(): array
    {
        return [
            'api_fixture_id' => 'required|integer|exists:fixtures,api_fixture_id',
            'predicted_home' => 'required|integer|min:0|max:99',
            'predicted_away' => 'required|integer|min:0|max:99',
        ];
    }

    public function messages(): array
    {
        return [
            'api_fixture_id.required' => 'Fixture is required.',
            'api_fixture_id.exists' => 'Fixture not found.',
            'predicted_home.required' => 'Enter a valid home score (0–99).',
            'predicted_away.required' => 'Enter a valid away score (0–99).',
            'predicted_home.min' => 'Score must be at least 0.',
            'predicted_home.max' => 'Score cannot exceed 99.',
            'predicted_away.min' => 'Score must be at least 0.',
            'predicted_away.max' => 'Score cannot exceed 99.',
        ];
    }

    protected function failedValidation(Validator $validator)
    {
        // For API requests (JSON) we want a proper JSON error response
        if ($this->expectsJson()) {
            throw new HttpResponseException(response()->json([
                'error' => 'Please fix the errors below.',
                'errors' => $validator->errors(),
            ], 422));
        }
        parent::failedValidation($validator);
    }
}