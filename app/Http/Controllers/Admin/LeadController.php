<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Lead;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class LeadController extends Controller
{
    public function index(Request $request): View
    {
        return view('admin.leads.index', ['leads' => $this->query($request)->paginate(25)->withQueryString(), 'statuses' => Lead::STATUSES]);
    }

    public function show(Lead $lead): View
    {
        return view('admin.leads.show', ['lead' => $lead->load('package'), 'statuses' => Lead::STATUSES,
            'consents' => \App\Models\MarketingConsent::where('email', $lead->email)->latest()->get()]);
    }

    public function update(Request $request, Lead $lead): RedirectResponse
    {
        $lead->update($request->validate(['status' => ['required', Rule::in(Lead::STATUSES)], 'admin_notes' => ['nullable', 'string', 'max:5000']]));

        return back()->with('success', 'Lead updated.');
    }

    public function export(Request $request): StreamedResponse
    {
        $rows = $this->query($request)->get();

        return response()->streamDownload(function () use ($rows) {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['id', 'created_at', 'type', 'status', 'name', 'email', 'phone', 'country', 'service', 'preferred_contact', 'utm_source', 'utm_campaign']);
            foreach ($rows as $l) {
                // Prefix formula-like values to prevent CSV injection in spreadsheet apps.
                $safe = fn ($v) => is_string($v) && preg_match('/^[=+\-@]/', $v) ? "'".$v : $v;
                fputcsv($out, array_map($safe, [$l->id, $l->created_at, $l->type, $l->status, $l->name, $l->email, $l->phone, $l->country, $l->service, $l->preferred_contact, $l->tracking['utm_source'] ?? null, $l->tracking['utm_campaign'] ?? null]));
            }
            fclose($out);
        }, 'leads-'.now()->format('Y-m-d').'.csv', ['Content-Type' => 'text/csv']);
    }

    private function query(Request $request)
    {
        $q = Lead::query()->latest();
        if ($s = $request->query('status')) {
            $q->where('status', $s);
        }
        if ($t = trim((string) $request->query('q'))) {
            $q->where(fn ($w) => $w->where('name', 'like', "%$t%")->orWhere('email', 'like', "%$t%")->orWhere('phone', 'like', "%$t%"));
        }

        return $q;
    }
}
