<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreEvaluationRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return auth()->check();
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'criterion_id' => 'required|exists:criteria,id',
            'candidate_a_id' => 'required|exists:candidates,id',
            'candidate_b_id' => 'required|exists:candidates,id|different:candidate_a_id',
            'comparison_value' => 'required|numeric|min:0.11|max:9',
        ];
    }

    /**
     * Get custom error messages for validator errors.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'criterion_id.required' => 'Please select a criterion.',
            'criterion_id.exists' => 'The selected criterion is invalid.',
            'candidate_a_id.required' => 'Please select the first candidate.',
            'candidate_a_id.exists' => 'The first candidate is invalid.',
            'candidate_b_id.required' => 'Please select the second candidate.',
            'candidate_b_id.exists' => 'The second candidate is invalid.',
            'candidate_b_id.different' => 'Please select two different candidates.',
            'comparison_value.required' => 'Please provide a comparison value.',
            'comparison_value.numeric' => 'The comparison value must be a number.',
            'comparison_value.min' => 'The comparison value must be at least 0.11.',
            'comparison_value.max' => 'The comparison value cannot exceed 9.',
        ];
    }
}