<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateArticleRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        // If is false you get  403 This action is unauthorized on update
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [            
            'a_cc' => ['nullable', 'array'],
            'a_cc.*' => ['email'],

            'a_bcc' => ['nullable', 'array'],
            'a_bcc.*' => ['email'],

            'a_subject' => ['required', 'string'],
            'a_body' => ['required', 'string'],

            'attachments' => ['nullable', 'array'],
            'attachments.*' => ['file'],

            'delete_attachments' => ['nullable', 'array'],
            'delete_attachments.*' => ['integer'],
        ];
    }
}
