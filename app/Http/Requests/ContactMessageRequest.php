<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ContactMessageRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'name'     => ['required','string','max:35'],
            'email'    => ['required','email','max:35'],
            'phone'    => ['required','string','max:35'],
            'message'  => ['nullable','string','max:500'],
            'checkbox' => ['nullable','boolean'],
            'file'     => ['required_if:checkbox,1','nullable','file','image','max:5120'], // 5MB
        ];
    }

    public function messages(): array
    {
        return [
            'file.required_if' => 'Файл обовʼязковий, якщо встановлено чекбокс.',
        ];
    }
}
