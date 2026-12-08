<?php

namespace App\Http\Requests;

use App\Http\Requests\Concerns\GuardsAgainstSpam;
use App\Support\Countries;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreLeadRequest extends FormRequest
{
    use GuardsAgainstSpam { withValidator as traitWithValidator; }

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email:rfc', 'max:190'],
            'country' => ['nullable', Rule::in(Countries::codes())],
            'phone' => ['nullable', 'string', 'max:32', 'phone:country,INTERNATIONAL'],
            'service' => ['nullable', 'string', Rule::exists('services', 'slug')],
            'package' => ['nullable', 'string', Rule::exists('packages', 'slug')],
            'preferred_contact' => ['nullable', Rule::in(['email', 'phone', 'sms', 'whatsapp'])],
            'message' => ['required', 'string', 'max:3000'],
            'type' => ['nullable', Rule::in(['contact', 'discuss', 'quote', 'package', 'home'])],
            'source_page' => ['nullable', 'string', 'max:300'],
            'sms_consent' => ['nullable', 'boolean'],
            'email_consent' => ['nullable', 'boolean'],
            ...$this->spamRules(),
        ];
    }

    public function withValidator($validator): void
    {
        $this->traitWithValidator($validator);
        $validator->after(function ($v) {
            // A phone number is required when the customer asks to be called or messaged.
            if (in_array($this->input('preferred_contact'), ['phone', 'sms', 'whatsapp'], true) && blank($this->input('phone'))) {
                $v->errors()->add('phone', 'Please add a phone number so we can reach you that way.');
            }
            if ($this->boolean('sms_consent') && blank($this->input('phone'))) {
                $v->errors()->add('phone', 'Add a phone number to receive SMS messages.');
            }
        });
    }

    public function messages(): array
    {
        return ['phone.phone' => 'Enter a valid phone number for the selected country (or include the country code, e.g. +1).'];
    }
}
