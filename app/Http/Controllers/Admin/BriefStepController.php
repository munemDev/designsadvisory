<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BriefStep;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/** Edit the custom brief questionnaire (titles, intros, field definitions as JSON). */
class BriefStepController extends Controller
{
    private const TYPES = ['text', 'textarea', 'url', 'email', 'tel', 'select', 'cards', 'cards-multi', 'chips', 'palettes', 'colors', 'checkbox', 'radio', 'country', 'files', 'portfolio'];

    public function index(): View
    {
        return view('admin.brief-steps.index', ['steps' => BriefStep::orderBy('number')->get()]);
    }

    public function edit(BriefStep $step): View
    {
        return view('admin.brief-steps.edit', ['step' => $step, 'types' => self::TYPES]);
    }

    public function update(Request $request, BriefStep $step): RedirectResponse
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:160'], 'intro' => ['nullable', 'string', 'max:255'],
            'fields' => ['required', 'json'], 'is_skippable' => ['nullable', 'boolean'], 'is_active' => ['nullable', 'boolean'],
        ]);
        $fields = json_decode($data['fields'], true);
        $errors = [];
        if (! is_array($fields) || ! array_is_list($fields)) {
            $errors[] = 'Fields must be a JSON list.';
        } else {
            $names = [];
            foreach ($fields as $i => $f) {
                if (! is_array($f) || empty($f['name']) || ! preg_match('/^[a-z][a-z0-9_]{0,59}$/', (string) $f['name'])) {
                    $errors[] = "Field #$i needs a snake_case name.";
                } elseif (in_array($f['name'], $names, true)) {
                    $errors[] = "Duplicate field name {$f['name']}.";
                }
                $names[] = $f['name'] ?? null;
                if (! in_array($f['type'] ?? null, self::TYPES, true)) {
                    $errors[] = "Field #$i has an unknown type.";
                }
            }
            if ($step->key === 'contact') {
                foreach (['full_name', 'email'] as $req) {
                    if (! in_array($req, $names, true)) {
                        $errors[] = "The contact step must keep the $req field.";
                    }
                }
            }
        }
        if ($errors) {
            return back()->withErrors(['fields' => implode(' ', $errors)])->withInput();
        }
        $step->update(['title' => $data['title'], 'intro' => $data['intro'], 'fields' => $fields,
            'is_skippable' => $request->boolean('is_skippable'), 'is_active' => $step->key === 'contact' ? true : $request->boolean('is_active')]);

        return back()->with('success', 'Step saved.');
    }
}
