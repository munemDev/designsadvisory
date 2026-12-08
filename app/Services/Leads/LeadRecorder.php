<?php

namespace App\Services\Leads;

use App\Models\Lead;
use App\Models\MarketingConsent;
use App\Models\Package;
use App\Notifications\NewLeadNotification;
use App\Support\Consent;
use App\Support\Tracking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;
use Propaganistas\LaravelPhone\PhoneNumber;
use Throwable;

class LeadRecorder
{
    public function record(array $data, Request $request, string $defaultType = 'contact'): Lead
    {
        $lead = DB::transaction(function () use ($data, $request, $defaultType) {
            $phone = $this->normalizePhone($data['phone'] ?? null, $data['country'] ?? null);
            $lead = Lead::create([
                'type' => $data['type'] ?? $defaultType,
                'name' => $data['name'],
                'email' => mb_strtolower($data['email']),
                'phone' => $phone,
                'country' => $data['country'] ?? null,
                'service' => $data['service'] ?? null,
                'package_id' => isset($data['package']) ? Package::where('slug', $data['package'])->value('id') : null,
                'preferred_contact' => $data['preferred_contact'] ?? null,
                'message' => $data['message'] ?? null,
                'source_page' => $data['source_page'] ?? $request->headers->get('referer'),
                'tracking' => Tracking::current() ?: null,
                'user_id' => $request->user()?->id,
                'ip_address' => $request->ip(),
            ]);
            $this->recordConsents($data, $request, 'lead:'.$lead->id, $lead->email, $phone);

            return $lead;
        });

        $this->notifyStaff($lead);

        return $lead;
    }

    public function recordConsents(array $data, Request $request, string $source, string $email, ?string $phone): void
    {
        foreach (['sms' => Consent::sms(), 'email' => Consent::email()] as $channel => $wording) {
            if (! empty($data[$channel.'_consent'])) {
                MarketingConsent::create([
                    'email' => mb_strtolower($email), 'phone' => $phone, 'channel' => $channel, 'granted' => true,
                    'wording' => $wording, 'source' => $source, 'ip_address' => $request->ip(),
                    'user_agent' => mb_substr((string) $request->userAgent(), 0, 255),
                ]);
            }
        }
    }

    public function normalizePhone(?string $phone, ?string $country): ?string
    {
        if (blank($phone)) {
            return null;
        }
        try {
            return (new PhoneNumber($phone, $country ? [$country] : []))->formatE164();
        } catch (Throwable) {
            return mb_substr($phone, 0, 32);
        }
    }

    private function notifyStaff(Lead $lead): void
    {
        try {
            Notification::route('mail', config('brand.email'))->notify(new NewLeadNotification($lead));
        } catch (Throwable $e) {
            report($e); // the lead is saved; a mail outage must not lose it or fake an error to the visitor
        }
    }
}
