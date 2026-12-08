<?php

namespace App\Http\Requests\LogoMaker;

use App\Support\MakerOptions;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PreferencesRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'styles' => ['nullable', 'array', 'max:3'],
            'styles.*' => ['string', Rule::exists('logo_categories', 'slug')],
            'icons' => ['nullable', 'array', 'max:4'],
            'icons.*' => ['string', Rule::in(array_keys(MakerOptions::ICONS))],
            'personality' => ['nullable', 'array', 'max:4'],
            'personality.*' => ['string', Rule::in(array_keys(MakerOptions::PERSONALITY))],
            'colors' => ['nullable', 'array', 'max:4'],
            'colors.*' => ['string', Rule::in(array_keys(MakerOptions::COLORS))],
            'fonts' => ['nullable', 'array', 'max:5'],
            'fonts.*' => ['string', Rule::in(array_keys(MakerOptions::FONTS))],
        ];
    }

    public function messages(): array
    {
        return ['styles.max' => 'Choose up to three styles.', 'icons.max' => 'Choose up to four icon themes.', 'personality.max' => 'Choose up to four personality words.', 'colors.max' => 'Choose up to four colour families.'];
    }
}
