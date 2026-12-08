@props(['prefix' => '', 'sms' => null, 'email' => null])
{{-- Optional, explicit, never pre-checked by default ($sms/$email only restore the customer's own earlier choice on a saved draft). Each channel is recorded separately. --}}
<div class="consent-box">
    <div class="form-check">
        <input class="form-check-input" type="checkbox" value="1" id="{{ $prefix }}sms_consent" name="sms_consent" @checked(old('sms_consent', $sms))>
        <label class="form-check-label" for="{{ $prefix }}sms_consent">{{ \App\Support\Consent::sms() }}</label>
    </div>
    <div class="form-check">
        <input class="form-check-input" type="checkbox" value="1" id="{{ $prefix }}email_consent" name="email_consent" @checked(old('email_consent', $email))>
        <label class="form-check-label" for="{{ $prefix }}email_consent">{{ \App\Support\Consent::email() }}</label>
    </div>
    <small class="text-muted-2">Both are optional. See our <a href="{{ route('legal.privacy-policy') }}">privacy policy</a>.</small>
</div>
