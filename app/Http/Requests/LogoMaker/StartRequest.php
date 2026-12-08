<?php

namespace App\Http\Requests\LogoMaker;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StartRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:60'],
            'slogan' => ['nullable', 'string', 'max:80'],
            'industry' => ['nullable', 'string', Rule::exists('industries', 'slug')],
            'keywords' => ['nullable', 'string', 'max:120'],
            'style' => ['nullable', 'string', Rule::exists('logo_categories', 'slug')],
        ];
    }

    public function attributes(): array
    {
        return ['name' => 'business name'];
    }
}
