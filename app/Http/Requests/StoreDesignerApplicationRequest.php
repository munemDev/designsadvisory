<?php

namespace App\Http\Requests;

use App\Http\Requests\Concerns\GuardsAgainstSpam;
use App\Models\DesignerApplication;
use App\Support\Countries;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreDesignerApplicationRequest extends FormRequest
{
    use GuardsAgainstSpam;

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'full_name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email:rfc', 'max:190'],
            'country' => ['required', Rule::in(Countries::codes())],
            'phone' => ['nullable', 'string', 'max:32', 'phone:country,INTERNATIONAL'],
            'experience' => ['required', Rule::in(array_keys(DesignerApplication::EXPERIENCE))],
            'specialties' => ['required', 'array', 'min:1', 'max:8'],
            'specialties.*' => [Rule::in(array_keys(DesignerApplication::SPECIALTIES))],
            'portfolio_url' => ['nullable', 'url:https,http', 'max:255', 'required_without:files'],
            'files' => ['nullable', 'array', 'max:5'],
            'files.*' => ['file', 'max:10240', 'mimes:pdf,jpg,jpeg,png,webp'],
            'introduction' => ['required', 'string', 'min:40', 'max:3000'],
            'terms' => ['accepted'],
            ...$this->spamRules(),
        ];
    }

    public function messages(): array
    {
        return [
            'portfolio_url.required_without' => 'Add a portfolio link or upload at least one sample.',
            'terms.accepted' => 'Please confirm the work you submit is your own.',
            'introduction.min' => 'Tell us a little more about yourself (at least 40 characters).',
            'files.*.mimes' => 'Samples must be PDF, JPG, PNG or WebP files.',
            'files.*.max' => 'Each sample must be 10 MB or smaller.',
        ];
    }
}
