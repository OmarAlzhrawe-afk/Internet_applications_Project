<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Support\Facades\Http;

class CreateComplaintRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'title' => 'nullable|string|max:255',
            'type' => 'required|in:خدمة,سلوك,بنية تحتية',
            'priority' => 'nullable|in:high,low,medium',
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
            'address_text' => 'nullable|string',
            'user_id' => 'required|exists:users,id',
            'agency_id' => 'required|exists:government_agencies,id',
        ];
    }
    public function messages()
    {
        return [
            'title.string' => 'The title must be a string.',
            'title.max' => 'The title may not be greater than 255 characters.',
            'type.required' => 'The type field is required.',
            'type.in' => 'The selected type is invalid.',
            'priority.in' => 'The selected priority is invalid.',
            'status.in' => 'The selected status is invalid.',
            'latitude.numeric' => 'The latitude must be a number.',
            'latitude.between' => 'The latitude must be between -90 and 90.',
            'longitude.numeric' => 'The longitude must be a number.',
            'longitude.between' => 'The longitude must be between -180 and 180.',
            'address_text.string' => 'The address text must be a string.',
            'internal_notes.array' => 'The internal notes must be an array.',
            'user_id.required' => 'The user ID field is required.',
            'user_id.exists' => 'The specified user does not exist.',
            'locked_by_id.exists' => 'The specified locked by user does not exist.',
            'lock_expires_at.date' => 'The lock expires at must be a valid date.',
            'is_locked.boolean' => 'The is locked field must be true or false.',
            'agency_id.required' => 'The agency ID field is required.',
            'agency_id.exists' => 'The specified agency does not exist.',
        ];
    }
    public function failedValidation(Validator $validator)
    {
        throw new HttpResponseException(
            response()->json([
                'success' => false,
                'message' => 'Validation errors',
                'errors' => $validator->errors()
            ], 422)
        );
    }
}
