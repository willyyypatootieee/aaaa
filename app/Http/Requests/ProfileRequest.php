<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class ProfileRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()?->can('manage-cv') ?? false;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'photo_url' => ['required_without:photo', 'nullable', 'prohibits:photo', 'string', 'url:https', 'max:2048'],
            'photo' => [
                'required_without:photo_url',
                'nullable',
                'prohibits:photo_url',
                'image',
                'mimes:png,jpg,jpeg',
                'extensions:png,jpg,jpeg',
                'max:2048',
                'dimensions:max_width=6000,max_height=6000',
            ],
        ];
    }
}
