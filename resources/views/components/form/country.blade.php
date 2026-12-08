@props(['name' => 'country', 'value' => null, 'required' => false, 'id' => null, 'dial' => true])
@php($id ??= $name.'-'.\Illuminate\Support\Str::random(4))
<label class="form-label" for="{{ $id }}">Country @if($required)<span aria-hidden="true">*</span>@endif</label>
<select id="{{ $id }}" name="{{ $name }}" class="form-select @error($name) is-invalid @enderror" @required($required) autocomplete="country">
    <option value="">Select your country</option>
    @foreach ($dial ? \App\Support\Countries::withDialCodes() : \App\Support\Countries::LIST as $code => $label)
        <option value="{{ $code }}" @selected(old($name, $value) === $code)>{{ $label }}</option>
    @endforeach
</select>
@error($name)<span class="field-error">{{ $message }}</span>@enderror
