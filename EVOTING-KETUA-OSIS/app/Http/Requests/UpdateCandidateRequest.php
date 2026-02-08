<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateCandidateRequest extends FormRequest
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
            'candidate_number' => ['required', 'integer',],
            'name' => ['required', 'string', 'max:255'] ,
            'vision' => ['nullable', 'string', 'max:255'] ,
            'mission' => ['nullable', 'string', 'max:255'] ,
            'photo_path' => ['nullable', 'string',] ,
            'total_votes' => ['required', 'integer', 'max:255'] ,
        ];
    }
}
