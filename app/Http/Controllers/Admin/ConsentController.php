<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MarketingConsent;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ConsentController extends Controller
{
    public function index(Request $request): View
    {
        return view('admin.consents', ['consents' => MarketingConsent::when($request->query('channel'), fn ($q, $c) => $q->where('channel', $c))->latest()->paginate(50)->withQueryString()]);
    }

    public function export(): StreamedResponse
    {
        return response()->streamDownload(function () {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['created_at', 'email', 'phone', 'channel', 'granted', 'source', 'ip_address', 'wording']);
            MarketingConsent::orderBy('id')->chunk(500, function ($rows) use ($out) {
                foreach ($rows as $c) {
                    fputcsv($out, [$c->created_at, $c->email, $c->phone, $c->channel, $c->granted ? 'yes' : 'no', $c->source, $c->ip_address, $c->wording]);
                }
            });
            fclose($out);
        }, 'marketing-consents-'.now()->format('Y-m-d').'.csv', ['Content-Type' => 'text/csv']);
    }
}
