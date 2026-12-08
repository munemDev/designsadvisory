<?php

namespace App\Http\Controllers\Admin;

use App\Admin\ResourceRegistry;
use App\Http\Controllers\Controller;
use App\Services\LogoMaker\EngineAssets;
use App\Support\SvgSanitizer;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/** Generic CRUD for the definitions in App\Admin\ResourceRegistry. */
class ResourceController extends Controller
{
    public function index(Request $request, string $resource): View
    {
        $def = $this->def($resource);
        $q = $def['model']::query()->with($def['with'] ?? []);
        if (($term = trim((string) $request->query('q'))) !== '' && ! empty($def['search'])) {
            $q->where(function ($w) use ($def, $term) {
                foreach ($def['search'] as $col) {
                    $w->orWhere($col, 'like', '%'.$term.'%');
                }
            });
        }
        foreach (array_keys($def['filters'] ?? []) as $col) {
            if ($request->filled($col)) {
                $q->where($col, $request->query($col));
            }
        }
        foreach ($def['order'] ?? ['id'] as $col) {
            $q->orderBy($col);
        }

        return view('admin.resources.index', [
            'key' => $resource, 'def' => $def, 'items' => $q->paginate(25)->withQueryString(),
            'filters' => collect($def['filters'] ?? [])->map(fn ($f) => $f())->all(),
        ]);
    }

    public function create(string $resource): View
    {
        $def = $this->def($resource);
        abort_if($def['no_create'] ?? false, 404);

        return view('admin.resources.form', ['key' => $resource, 'def' => $def, 'item' => new $def['model'], 'options' => $this->options($def)]);
    }

    public function store(Request $request, string $resource): RedirectResponse
    {
        $def = $this->def($resource);
        abort_if($def['no_create'] ?? false, 404);
        $item = new $def['model'];
        $this->save($request, $def, $item);

        return redirect()->route('admin.resources.index', $resource)->with('success', ucfirst($def['singular']).' created.');
    }

    public function edit(string $resource, int $id): View
    {
        $def = $this->def($resource);

        return view('admin.resources.form', ['key' => $resource, 'def' => $def, 'item' => $def['model']::with($def['with'] ?? [])->findOrFail($id), 'options' => $this->options($def)]);
    }

    public function update(Request $request, string $resource, int $id): RedirectResponse
    {
        $def = $this->def($resource);
        $item = $def['model']::findOrFail($id);
        $this->save($request, $def, $item);

        return redirect()->route('admin.resources.edit', [$resource, $id])->with('success', 'Saved.');
    }

    public function destroy(string $resource, int $id): RedirectResponse
    {
        $def = $this->def($resource);
        abort_if($def['no_delete'] ?? false, 404);
        $item = $def['model']::findOrFail($id);
        try {
            $item->delete();
        } catch (\Illuminate\Database\QueryException) {
            return back()->with('error', 'This '.$def['singular'].' is in use and cannot be deleted. Deactivate it instead.');
        }
        $this->afterChange($def);

        return redirect()->route('admin.resources.index', $resource)->with('success', ucfirst($def['singular']).' deleted.');
    }

    // ------------------------------------------------------------------ internals
    private function def(string $resource): array
    {
        $def = ResourceRegistry::get($resource) ?? abort(404);
        Gate::authorize($def['gate']);

        return $def;
    }

    private function options(array $def): array
    {
        return collect($def['fields'])->map(fn ($f) => isset($f['options']) ? (is_callable($f['options']) ? ($f['options'])() : $f['options']) : null)->all();
    }

    private function save(Request $request, array $def, Model $item): void
    {
        $rules = [];
        foreach ($def['fields'] as $name => $f) {
            $r = is_string($f['rules'] ?? null) ? explode('|', $f['rules']) : ($f['rules'] ?? ['nullable']);
            if (! empty($f['unique'])) {
                $r[] = Rule::unique($item->getTable(), $name)->ignore($item->getKey());
            }
            if ($f['type'] === 'image') {
                $r = [($f['required_on_create'] ?? false) && ! $item->exists ? 'required' : 'nullable', 'image', 'mimes:jpg,jpeg,png,webp,svg', 'max:5120'];
            }
            if ($f['type'] === 'checkbox') {
                $r = ['nullable', 'boolean'];
            }
            $rules[$name] = $r;
        }
        $data = $request->validate($rules);

        $attrs = [];
        $features = null;
        foreach ($def['fields'] as $name => $f) {
            $v = $data[$name] ?? null;
            switch ($f['type']) {
                case 'checkbox':
                    $attrs[$name] = $request->boolean($name);
                    break;
                case 'money':
                    $attrs[$name] = $v === null || $v === '' ? null : (int) round(((float) $v) * 100);
                    break;
                case 'json':
                    $attrs[$name] = $v === null || $v === '' ? null : json_decode($v, true);
                    break;
                case 'tags':
                    $attrs[$name] = $v === null ? [] : array_values(array_filter(array_map(fn ($t) => Str::slug(trim($t)), explode(',', $v))));
                    break;
                case 'html':
                    $attrs[$name] = $this->cleanHtml((string) $v);
                    break;
                case 'svg':
                    $clean = SvgSanitizer::sanitizeInner((string) $v);
                    abort_if($clean === null || $clean === '', 422, 'The SVG markup could not be parsed.');
                    $attrs[$name] = $clean;
                    break;
                case 'image':
                    if ($request->hasFile($name)) {
                        $path = $request->file($name)->store('uploads/'.($f['dir'] ?? 'misc'), 'public');
                        $attrs[$name] = 'storage/'.$path;
                    }
                    break;
                case 'features':
                    $features = $v;
                    break;
                case 'number':
                    $attrs[$name] = $v === null || $v === '' ? 0 : (int) $v;
                    break;
                default:
                    $attrs[$name] = $v;
            }
        }
        if (array_key_exists('slug', $def['fields']) && blank($attrs['slug'] ?? null)) {
            $source = $attrs['name'] ?? $attrs['title'] ?? Str::random(8);
            $slug = Str::slug($source) ?: Str::lower(Str::random(8));
            $base = $slug;
            $i = 2;
            while ($def['model']::where('slug', $slug)->whereKeyNot($item->getKey())->exists()) {
                $slug = $base.'-'.$i++;
            }
            $attrs['slug'] = $slug;
        }
        if (isset($attrs['compare_at_cents']) && $attrs['compare_at_cents'] === 0) {
            $attrs['compare_at_cents'] = null;
        }

        $item->forceFill($attrs)->save();

        if ($features !== null && method_exists($item, 'features')) {
            $item->features()->delete();
            $order = 0;
            foreach (preg_split('/\R/', $features) as $line) {
                $line = trim($line);
                if ($line === '') {
                    continue;
                }
                $highlight = str_starts_with($line, '*');
                $line = ltrim($line, '* ');
                [$group, $label] = str_contains($line, '|') ? array_map('trim', explode('|', $line, 2)) : [null, $line];
                $item->features()->create(['label' => mb_substr($label, 0, 255), 'group' => $group, 'is_highlight' => $highlight, 'sort_order' => $order++]);
            }
        }
        $this->afterChange($def);
    }

    private function afterChange(array $def): void
    {
        if (! empty($def['engine'])) {
            EngineAssets::flush();
            Cache::flush(); // showcase renders depend on engine assets
        }
    }

    /** Allow a small set of formatting tags; strip scripts, styles, event handlers and javascript: URLs. */
    private function cleanHtml(string $html): string
    {
        $html = strip_tags($html, '<p><br><a><strong><b><em><i><ul><ol><li><h2><h3><h4><blockquote><table><thead><tbody><tr><th><td>');
        $html = preg_replace('/\s+on[a-z]+\s*=\s*("[^"]*"|\'[^\']*\'|[^\s>]+)/i', '', $html) ?? '';
        $html = preg_replace('/\s+style\s*=\s*("[^"]*"|\'[^\']*\')/i', '', $html) ?? '';

        return preg_replace('/href\s*=\s*(["\'])\s*(javascript|data|vbscript):[^"\']*\1/i', 'href="#"', $html) ?? '';
    }
}
