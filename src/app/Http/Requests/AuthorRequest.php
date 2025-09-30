<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AuthorRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'last_name' => 'required|string|min:3',
            'first_name' => 'required|string',
            'patronymic' => 'nullable|string',
        ];
    }
}
