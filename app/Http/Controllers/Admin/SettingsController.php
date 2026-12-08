<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Support\Brand;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/** Brand & contact settings. Secrets (API keys, SMTP, payment keys) live only in .env and are never editable or shown here. */
class SettingsController extends Controller
{
    public const FIELDS = [
        'Brand' => [
            'name' => ['Brand name', 'required|string|max:80'], 'tagline' => ['Tagline', 'nullable|string|max:160'],
            'color_primary' => ['Primary colour', 'nullable|regex:/^#[0-9a-fA-F]{6}$/'], 'color_accent' => ['Accent colour', 'nullable|regex:/^#[0-9a-fA-F]{6}$/'],
            'copyright' => ['Copyright line', 'nullable|string|max:160'],
        ],
        'Contact' => [
            'email' => ['Public email', 'required|email|max:190'], 'orders_email' => ['Orders email', 'nullable|email|max:190'],
            'phone' => ['Phone', 'nullable|string|max:40'], 'whatsapp' => ['WhatsApp number', 'nullable|string|max:40'],
            'address' => ['Business address', 'nullable|string|max:300'], 'hours' => ['Opening hours', 'nullable|string|max:120'],
        ],
        'Social' => [
            'social_instagram' => ['Instagram URL', 'nullable|url|max:255'], 'social_facebook' => ['Facebook URL', 'nullable|url|max:255'],
            'social_linkedin' => ['LinkedIn URL', 'nullable|url|max:255'], 'social_x' => ['X URL', 'nullable|url|max:255'],
            'social_youtube' => ['YouTube URL', 'nullable|url|max:255'], 'social_pinterest' => ['Pinterest URL', 'nullable|url|max:255'], 'social_behance' => ['Behance URL', 'nullable|url|max:255'], 'social_dribbble' => ['Dribbble URL', 'nullable|url|max:255'],
        ],
        'SEO & commerce' => [
            'seo_description' => ['Default meta description', 'nullable|string|max:320'],
            'tax_rate_bps' => ['Tax rate (basis points, 825 = 8.25%)', 'nullable|integer|min:0|max:5000'],
        ],
    ];

    public function edit(): View
    {
        return view('admin.settings', ['groups' => self::FIELDS, 'values' => Brand::all()]);
    }

    public function update(Request $request): RedirectResponse
    {
        $rules = collect(self::FIELDS)->flatMap(fn ($g) => collect($g)->map(fn ($f) => $f[1]))->all();
        $data = $request->validate($rules);
        foreach (self::FIELDS as $group => $fields) {
            foreach (array_keys($fields) as $key) {
                Setting::updateOrCreate(['key' => $key], ['group' => $group, 'value' => $data[$key] ?? null]);
            }
        }
        Brand::flush();

        return back()->with('success', 'Settings saved.');
    }
}
