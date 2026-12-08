<?php

namespace App\Support;

/** The exact wording shown next to each opt-in. Stored with every consent record. */
final class Consent
{
    public static function sms(): string
    {
        return 'Yes, '.Brand::name().' may send me project updates and offers by SMS. Message and data rates may apply. Reply STOP to opt out at any time.';
    }

    public static function email(): string
    {
        return 'Yes, send me design tips and offers by email. I can unsubscribe at any time.';
    }
}
