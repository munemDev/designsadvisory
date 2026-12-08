<?php

namespace App\Http\Requests\Concerns;

use Illuminate\Validation\Validator;

/** Honeypot + minimum fill time. Bots fill the hidden field or submit instantly. */
trait GuardsAgainstSpam
{
    protected int $minSeconds = 3;

    protected function spamRules(): array
    {
        return ['website_url' => ['nullable', 'max:0'], '_ts' => ['required', 'integer']];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $v) {
            if (filled($this->input('website_url'))) {
                $v->errors()->add('name', 'Your submission could not be processed.');
            }
            $ts = (int) $this->input('_ts');
            if ($ts > 0 && (time() - $ts) < $this->minSeconds && ! app()->runningUnitTests()) {
                $v->errors()->add('name', 'That was quick! Please take a moment and submit again.');
            }
        });
    }
}
