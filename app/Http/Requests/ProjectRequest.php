<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class ProjectRequest extends FormRequest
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
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $rules = [
            'name'          => 'required|string|max:255',
            'category_id'   => 'required|exists:transaction,id',
            'client_id'     => 'required|exists:client,id',
            'start_date'    => 'required|date',
            'end_date'      => 'required|date|after_or_equal:start_date',
            'budget'        => 'required|numeric|min:0',
            'technology_ids'   => 'required|array|min:1',
            'technology_ids.*' => 'required|integer|distinct|exists:technology,id',
            'team_ids'      => 'required|array|min:1',
            'team_ids.*'    => 'required|integer|distinct|exists:team,id',
            'logo'          => 'nullable|mimes:jpg,jpeg,png,svg,webp|max:2048',
            'overview'      => 'nullable|string',
        ];

        if($this->isMethod('PUT') || $this->isMethod('PATCH')) {
            $rules['status'] = 'required|in:0,1';
        }
        return $rules;
    }
}
