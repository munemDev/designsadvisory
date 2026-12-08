<?php

namespace App\Http\Requests;

use App\Http\Requests\Concerns\GuardsAgainstSpam;
use App\Support\Countries;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CheckoutRequest extends FormRequest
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
            'country' => ['required', Rule::in(Countries::codes())],
            'phone' => ['nullable', 'string', 'max:32', 'phone:country,INTERNATIONAL'],
            'company' => ['nullable', 'string', 'max:120'],
            'notes' => ['nullable', 'string', 'max:2000'],
            'addons' => ['nullable', 'array', 'max:10'],
            'addons.*' => ['string', Rule::exists('package_addons', 'slug')->where('is_active', true)],
            'design' => ['nullable', 'uuid'],
            'brief' => ['nullable', 'uuid'],
            'idempotency_key' => ['required', 'string', 'size:36', 'uuid'],
            'terms' => ['accepted'],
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
        return [
            'terms.accepted' => 'Please accept the terms and refund policy to place your order.',
            'phone.phone' => 'Enter a valid phone number for the selected country (or include the country code).',
            'idempotency_key.*' => 'Your checkout session expired. Please review your order and submit again.',
        ];
    }
}
