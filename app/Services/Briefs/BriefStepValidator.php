<?php

namespace App\Services\Briefs;

use App\Models\BriefStep;
use App\Models\ColorPalette;
use App\Models\Industry;
use App\Models\PortfolioItem;
use App\Support\Countries;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

/**
 * Builds validation rules for a configurable brief step from its field definitions
 * (BriefStepSeeder / Admin → Brief questions) and returns only the values that apply,
 * honouring show_if (hidden fields are dropped) and required_if.
 */
class BriefStepValidator
{
    /**
     * @return array<string, mixed> field => clean value (files excluded; see fileFields())
     *
     * @throws ValidationException
     */
    public function validate(BriefStep $step, array $input, bool $draft = false): array
    {
        $rules = [];
        $attributes = [];
        $visible = [];
        foreach ($step->fields as $f) {
            $name = $f['name'];
            if (! $this->isVisible($f, $input)) {
                continue;
            }
            $visible[] = $f;
            $attributes[$name] = mb_strtolower($f['label'] ?? $name);
            $required = ! $draft && ($this->isRequired($f, $input));
            $base = [$required ? 'required' : 'nullable'];
            $max = $f['max'] ?? null;
            $maxItems = $f['max_items'] ?? null;

            switch ($f['type']) {
                case 'text':
                case 'textarea':
                    $rules[$name] = [...$base, 'string', 'max:'.($max ?? 255)];
                    break;
                case 'url':
                    $rules[$name] = [...$base, 'url:http,https', 'max:'.($max ?? 255)];
                    break;
                case 'email':
                    $rules[$name] = [...$base, 'email:rfc', 'max:'.($max ?? 190)];
                    break;
                case 'tel':
                    $rules[$name] = [...$base, 'string', 'max:32', 'phone:country,INTERNATIONAL'];
                    break;
                case 'country':
                    $rules[$name] = [...$base, Rule::in(Countries::codes())];
                    break;
                case 'checkbox':
                    $rules[$name] = ['nullable', 'boolean'];
                    break;
                case 'select':
                case 'cards':
                case 'radio':
                    $rules[$name] = [...$base, 'string', Rule::in($this->optionKeys($f))];
                    break;
                case 'cards-multi':
                case 'chips':
                    $rules[$name] = [...$base, 'array', $required ? 'min:1' : 'min:0', 'max:'.($maxItems ?? 10)];
                    $rules[$name.'.*'] = ['string', Rule::in($this->optionKeys($f))];
                    break;
                case 'palettes':
                    $rules[$name] = [...$base, 'array', 'max:'.($maxItems ?? 4)];
                    $rules[$name.'.*'] = ['string', Rule::exists('color_palettes', 'slug')];
                    break;
                case 'colors':
                    $rules[$name] = [...$base, 'array', 'max:'.($maxItems ?? 5)];
                    $rules[$name.'.*'] = ['nullable', 'regex:/^#[0-9a-fA-F]{6}$/'];
                    break;
                case 'portfolio':
                    $rules[$name] = [...$base, 'array', 'max:'.($maxItems ?? 6)];
                    $rules[$name.'.*'] = ['integer', Rule::exists('portfolio_items', 'id')->where('is_published', true)];
                    break;
                case 'files':
                    $rules[$name] = ['nullable', 'array', 'max:'.($maxItems ?? 5)];
                    $rules[$name.'.*'] = ['file', 'max:8192', 'mimes:jpg,jpeg,png,webp,pdf,svg'];
                    break;
            }
        }
        // Consent checkboxes are rendered on the contact step; never required.
        if ($step->key === 'contact') {
            $rules['sms_consent'] = ['nullable', 'boolean'];
            $rules['email_consent'] = ['nullable', 'boolean'];
        }

        $validator = Validator::make($input, $rules, [
            'phone' => 'Enter a valid phone number for the selected country (or include the country code, e.g. +1).',
        ], $attributes);
        if ($step->key === 'contact') {
            $validator->after(function ($v) use ($input) {
                if (! empty($input['sms_consent']) && blank($input['phone'] ?? null)) {
                    $v->errors()->add('phone', 'Add a phone number to receive SMS messages.');
                }
            });
        }
        $data = $validator->validate();

        $out = [];
        foreach ($visible as $f) {
            if ($f['type'] === 'files') {
                continue;
            }
            $v = $data[$f['name']] ?? null;
            if ($f['type'] === 'checkbox') {
                $v = (bool) $v;
            } elseif (is_array($v)) {
                $v = array_values(array_filter($v, fn ($x) => $x !== null && $x !== ''));
            } elseif (is_string($v)) {
                $v = trim($v);
            }
            $out[$f['name']] = $v;
        }
        // Fields hidden by show_if are explicitly cleared.
        foreach ($step->fields as $f) {
            if (! array_key_exists($f['name'], $out) && $f['type'] !== 'files') {
                $out[$f['name']] = null;
            }
        }
        if ($step->key === 'contact') {
            $out['sms_consent'] = (bool) ($data['sms_consent'] ?? false);
            $out['email_consent'] = (bool) ($data['email_consent'] ?? false);
        }

        return $out;
    }

    /** Whether a step's required answers are present (used before final submission). */
    public function isComplete(BriefStep $step, array $answers): bool
    {
        foreach ($step->fields as $f) {
            if ($f['type'] === 'files' || ! $this->isVisible($f, $answers) || ! $this->isRequired($f, $answers)) {
                continue;
            }
            $v = $answers[$f['name']] ?? null;
            if ($v === null || $v === '' || $v === []) {
                return false;
            }
        }

        return true;
    }

    public function isVisible(array $field, array $input): bool
    {
        foreach ((array) ($field['show_if'] ?? []) as $other => $expected) {
            $actual = $input[$other] ?? null;
            $allowed = (array) $expected;
            $match = false;
            foreach ($allowed as $a) {
                if ($a === $actual || ($a !== null && $actual !== null && (string) $a === (string) $actual)) {
                    $match = true;
                }
                if (($a === null || $a === false || $a === '0' || $a === '') && in_array($actual, [null, false, '0', '', 0], true)) {
                    $match = true;
                }
            }
            if (! $match) {
                return false;
            }
        }

        return true;
    }

    public function isRequired(array $field, array $input): bool
    {
        if (! empty($field['required'])) {
            return true;
        }
        foreach ((array) ($field['required_if'] ?? []) as $other => $values) {
            if (in_array($input[$other] ?? null, (array) $values, true)) {
                return true;
            }
        }

        return false;
    }

    /** @return array<int, string> */
    public function optionKeys(array $field): array
    {
        return array_map('strval', array_keys($this->options($field)));
    }

    /** Resolve a field's options (inline map or a named data source). */
    public function options(array $field): array
    {
        $o = $field['options'] ?? [];

        return match (true) {
            $o === 'industries' => Industry::orderBy('name')->pluck('name', 'slug')->all(),
            $o === 'palettes' => ColorPalette::where('is_active', true)->orderBy('sort_order')->pluck('name', 'slug')->all(),
            $o === 'portfolio' => PortfolioItem::published()->pluck('title', 'id')->all(),
            is_array($o) => $o,
            default => [],
        };
    }
}
