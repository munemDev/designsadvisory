<?php

namespace App\Http\Requests;

use App\Http\Requests\Concerns\GuardsAgainstSpam;
use App\Support\Countries;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SkipBriefRequest extends FormRequest
{
    use GuardsAgainstSpam { withValidator as traitWithValidator; }

    public function authorize(): bool
    {
        return \Illuminate\Support\Facades\Gate::allows('update', $this->route('brief'));
    }

    public function rules(): array
    {
        return [
            'full_name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email:rfc', 'max:190'],
            'country' => ['required', Rule::in(Countries::codes())],
            'preferred_channel' => ['required', Rule::in(['email', 'phone', 'sms', 'whatsapp'])],
            'phone' => ['nullable', 'required_unless:preferred_channel,email', 'string', 'max:32', 'phone:country,INTERNATIONAL'],
            'business_name' => ['nullable', 'string', 'max:60'],
            'notes' => ['nullable', 'string', 'max:2000'],
            'sms_consent' => ['nullable', 'boolean'],
            'email_consent' => ['nullable', 'boolean'],
            ...$this->spamRules(),
        ];
    }

    public function withValidator($validator): void
    {
        $this->traitWithValidator($validator);
        $validator->after(function ($v) {
            if ($this->boolean('sms_consent') && blank($this->input('phone'))) {
                $v->errors()->add('phone', 'Add a phone number to receive SMS messages.');
            }
        });
    }

    public function messages(): array
    {
        return ['phone.required_unless' => 'Add a phone number so we can reach you that way.', 'phone.phone' => 'Enter a valid phone number for the selected country (or include the country code).'];
    }
}
