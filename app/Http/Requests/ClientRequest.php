<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ClientRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    // public function rules(): array
    // {
    //     return [
    //         'name'   => 'required|string|max:255',
    //         'email'  => 'required|email|max:255',
    //         'phone'  => 'required|string|max:15',
    //     ];
    // }

    public function rules(): array
{
    $rules = [
        'name'  => 'required|string|max:255',
        'email' => 'nullable|email|max:255',
        'phone' => 'nullable|string|max:15',
    ];

    if ($this->isMethod('PUT') || $this->isMethod('PATCH')) {
        $rules['status'] = 'required|in:0,1';
    }

    return $rules;
}
}