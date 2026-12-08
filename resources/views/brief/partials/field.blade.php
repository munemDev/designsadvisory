@php
    $name = $f['name']; $type = $f['type']; $id = 'bf-'.$name;
    $value = old($name, $answers[$name] ?? null);
    $req = ! empty($f['required']);
    $opts = $options[$name] ?? [];
    $showIf = isset($f['show_if']) ? json_encode($f['show_if']) : null;
    $reqIf = isset($f['required_if']) ? json_encode($f['required_if']) : null;
    $errKey = $errors->has($name) ? $name : ($errors->has($name.'.*') ? $name.'.*' : null);
    $describedBy = trim((! empty($f['help']) ? $id.'-help ' : '').($errKey ? $id.'-err' : ''));
@endphp
<div class="field-block" data-field="{{ $name }}" @if($showIf) data-show-if="{{ $showIf }}" @endif @if($reqIf) data-required-if="{{ $reqIf }}" @endif>
@switch($type)
    @case('text') @case('url') @case('email') @case('tel')
        <label class="form-label" for="{{ $id }}">{{ $f['label'] }} @if($req)<span class="text-danger" aria-hidden="true">*</span>@endif</label>
        <input class="form-control @if($errKey) is-invalid @endif" id="{{ $id }}" name="{{ $name }}" type="{{ $type }}" value="{{ is_array($value) ? '' : $value }}" @if(! empty($f['max'])) maxlength="{{ $f['max'] }}" @endif @if($req) required @endif @if($describedBy) aria-describedby="{{ $describedBy }}" @endif
            @if($type === 'email') autocomplete="email" @elseif($type === 'tel') autocomplete="tel" @elseif($name === 'full_name') autocomplete="name" @elseif($name === 'business_name') autocomplete="organization" @endif>
        @break
    @case('textarea')
        <label class="form-label" for="{{ $id }}">{{ $f['label'] }} @if($req)<span class="text-danger" aria-hidden="true">*</span>@endif</label>
        <textarea class="form-control @if($errKey) is-invalid @endif" id="{{ $id }}" name="{{ $name }}" rows="4" @if(! empty($f['max'])) maxlength="{{ $f['max'] }}" @endif @if($req) required @endif @if($describedBy) aria-describedby="{{ $describedBy }}" @endif>{{ $value }}</textarea>
        @break
    @case('select')
        <label class="form-label" for="{{ $id }}">{{ $f['label'] }} @if($req)<span class="text-danger" aria-hidden="true">*</span>@endif</label>
        <select class="form-select @if($errKey) is-invalid @endif" id="{{ $id }}" name="{{ $name }}" @if($req) required @endif>
            <option value="">Choose…</option>
            @foreach ($opts as $k => $l)<option value="{{ $k }}" @selected((string) $value === (string) $k)>{{ $l }}</option>@endforeach
        </select>
        @break
    @case('country')
        <label class="form-label" for="{{ $id }}">{{ $f['label'] }} @if($req)<span class="text-danger" aria-hidden="true">*</span>@endif</label>
        <select class="form-select @if($errKey) is-invalid @endif" id="{{ $id }}" name="{{ $name }}" @if($req) required @endif autocomplete="country">
            <option value="">Select your country</option>
            @foreach ($opts as $k => $l)<option value="{{ $k }}" @selected($value === $k)>{{ $l }}</option>@endforeach
        </select>
        @break
    @case('cards') @case('radio') @case('cards-multi') @case('chips')
        @php($multi = in_array($type, ['cards-multi', 'chips'])) @php($vals = array_map('strval', (array) $value))
        <fieldset @if(! empty($f['max_items'])) data-max="{{ $f['max_items'] }}" @endif>
            <legend class="form-label">{{ $f['label'] }} @if($req)<span class="text-danger" aria-hidden="true">*</span>@endif @if(! empty($f['max_items']))<span class="fw-normal text-muted small">— up to {{ $f['max_items'] }}</span>@endif</legend>
            <div class="{{ in_array($type, ['chips', 'radio']) ? 'chip-group' : 'choice-grid' }}">
                @foreach ($opts as $k => $l)
                    <label class="{{ in_array($type, ['chips', 'radio']) ? 'chip' : 'choice' }}">
                        <input type="{{ $multi ? 'checkbox' : 'radio' }}" name="{{ $name }}{{ $multi ? '[]' : '' }}" value="{{ $k }}" @checked(in_array((string) $k, $vals, true)) @if($req && ! $multi) required @endif>
                        @if (in_array($type, ['chips', 'radio']))<span>{{ $l }}</span>@else<span class="choice__body"><strong>{{ $l }}</strong></span>@endif
                    </label>
                @endforeach
            </div>
        </fieldset>
        @break
    @case('checkbox')
        <div class="form-check form-switch">
            <input type="hidden" name="{{ $name }}" value="0">
            <input class="form-check-input" type="checkbox" role="switch" id="{{ $id }}" name="{{ $name }}" value="1" @checked($value)>
            <label class="form-check-label fw-bold" for="{{ $id }}">{{ $f['label'] }}</label>
        </div>
        @break
    @case('palettes')
        @php($vals = (array) $value)
        <fieldset data-max="{{ $f['max_items'] ?? 4 }}">
            <legend class="form-label">{{ $f['label'] }} <span class="fw-normal text-muted small">— up to {{ $f['max_items'] ?? 4 }}</span></legend>
            <div class="palette-grid">
                @foreach ($opts as $p)
                    <label class="choice palette-choice">
                        <input type="checkbox" name="{{ $name }}[]" value="{{ $p->slug }}" @checked(in_array($p->slug, $vals, true))>
                        <span class="choice__body"><span class="swatch-row" aria-hidden="true">@foreach (['primary', 'secondary', 'text', 'background'] as $c)<span style="background:{{ $p->colors[$c] ?? '#fff' }}"></span>@endforeach</span><strong>{{ $p->name }}</strong></span>
                    </label>
                @endforeach
            </div>
        </fieldset>
        @break
    @case('colors')
        @php($vals = array_values(array_filter((array) $value)))
        <fieldset>
            <legend class="form-label">{{ $f['label'] }}</legend>
            <div class="color-inputs" data-color-inputs data-max="{{ $f['max_items'] ?? 5 }}">
                @foreach ($vals ?: [] as $i => $c)
                    <span class="d-inline-flex align-items-center gap-1"><input type="color" name="{{ $name }}[]" value="{{ $c }}" aria-label="Colour {{ $i + 1 }}"><button type="button" class="btn btn-sm btn-link" data-remove-color aria-label="Remove colour {{ $i + 1 }}">×</button></span>
                @endforeach
                <button type="button" class="btn btn-sm btn-outline-ink" data-add-color data-name="{{ $name }}[]">+ Add colour</button>
            </div>
        </fieldset>
        @break
    @case('portfolio')
        @php($vals = array_map('intval', (array) $value))
        <fieldset data-max="{{ $f['max_items'] ?? 6 }}">
            <legend class="form-label">{{ $f['label'] }} <span class="fw-normal text-muted small">— optional, up to {{ $f['max_items'] ?? 6 }}</span></legend>
            @if (collect($opts)->isEmpty())<p class="small text-muted">No portfolio items to choose from yet.</p>@endif
            <div class="choice-grid">
                @foreach ($opts as $item)
                    <label class="choice"><input type="checkbox" name="{{ $name }}[]" value="{{ $item->id }}" @checked(in_array($item->id, $vals, true))>
                        <span class="choice__body p-2"><span class="choice__art"><img src="{{ $item->imageUrl() }}" alt="" loading="lazy" class="w-100 h-100" style="object-fit:cover"></span><small>{{ $item->title }}</small></span></label>
                @endforeach
            </div>
        </fieldset>
        @break
    @case('files')
        <label class="form-label" for="{{ $id }}">{{ $f['label'] }}</label>
        @if ($brief->attachments->isNotEmpty())
            <ul class="list-unstyled small mb-2">
                @foreach ($brief->attachments as $a)
                    <li class="d-flex align-items-center gap-2"><x-icon name="image" /> {{ $a->original_name }} <span class="text-muted">({{ number_format($a->size / 1024, 0) }} KB)</span>
                        <button class="btn btn-sm btn-link text-danger" type="submit" name="remove_attachment" value="{{ $a->id }}" formnovalidate onclick="this.form.intent.value='draft'">Remove</button></li>
                @endforeach
            </ul>
        @endif
        @if ($brief->attachments->count() < ($f['max_items'] ?? 5))
            <input class="form-control @if($errKey) is-invalid @endif" id="{{ $id }}" type="file" name="{{ $name }}[]" multiple accept=".jpg,.jpeg,.png,.webp,.pdf,.svg" @if($describedBy) aria-describedby="{{ $describedBy }}" @endif>
        @endif
        @break
@endswitch
@if (! empty($f['help']))<div class="form-text" id="{{ $id }}-help">{{ $f['help'] }}</div>@endif
@if ($errKey)<div class="field-error" id="{{ $id }}-err">{{ $errors->first($errKey) }}</div>@endif
</div>
