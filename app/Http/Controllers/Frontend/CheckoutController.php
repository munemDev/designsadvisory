<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Http\Requests\CheckoutRequest;
use App\Models\Brief;
use App\Models\Order;
use App\Models\Package;
use App\Models\SavedLogoDesign;
use App\Services\Orders\OrderService;
use App\Services\Orders\PriceCalculator;
use App\Services\Payments\GatewayManager;
use App\Support\Countries;
use App\Support\Seo;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Str;
use Illuminate\View\View;

class CheckoutController extends Controller
{
    public function __construct(private PriceCalculator $prices) {}

    public function show(Request $request, Package $package, GatewayManager $gateways): View|RedirectResponse
    {
        abort_unless($package->is_active && $package->category?->is_active, 404);
        if (! empty($package->meta['quote_required'])) {
            return redirect()->route('contact', ['package' => $package->slug])->with('info', $package->name.' is priced per project — tell us what you need and we will send a quote.');
        }
        [$design, $brief] = $this->context($request);
        Seo::set(['title' => 'Checkout — '.$package->name, 'noindex' => true]);
        $package->load(['features', 'category', 'bundleItems']);

        return view('checkout.show', [
            'package' => $package,
            'design' => $design,
            'brief' => $brief,
            'addons' => $this->prices->availableAddons(),
            'quote' => $this->prices->quote($package, (array) $request->old('addons', [])),
            'countries' => Countries::withDialCodes(),
            'gateway' => $gateways->active(),
            'idempotencyKey' => (string) Str::uuid(),
            'prefill' => [
                'name' => $request->user()?->name ?? $brief?->contact_name,
                'email' => $request->user()?->email ?? $brief?->contact_email,
                'phone' => $request->user()?->phone ?? $brief?->contact_phone,
                'country' => $request->user()?->country ?? $brief?->country,
                'company' => $request->user()?->company,
            ],
        ]);
    }

    public function store(CheckoutRequest $request, Package $package, OrderService $orders, GatewayManager $gateways): RedirectResponse
    {
        abort_unless($package->is_active && $package->category?->is_active && empty($package->meta['quote_required']), 404);
        [$design, $brief] = $this->context($request);
        $package->load(['features', 'category']);

        ['order' => $order, 'created' => $created] = $orders->place($package, $request->validated(), $request, $request->user(), $design, $brief);
        session()->push('orders.access', $order->id);

        if (! $created) {
            // A retry of an order that already exists: never charge or start payment twice.
            return redirect()->to($this->confirmationUrl($order))->with('info', 'This order was already placed — here are its details.');
        }
        $redirect = $gateways->active()->start($order);

        return $redirect ? redirect()->away($redirect) : redirect()->to($this->confirmationUrl($order));
    }

    public function confirmation(Order $order): View
    {
        Seo::set(['title' => 'Order '.$order->reference, 'noindex' => true]);

        return view('checkout.confirmation', ['order' => $order->load(['items', 'design', 'payments'])]);
    }

    public static function confirmationUrl(Order $order): string
    {
        return URL::temporarySignedRoute('checkout.confirmation', now()->addDays(30), ['order' => $order]);
    }

    /** Optional design / brief context, only when the visitor owns it. */
    private function context(Request $request): array
    {
        $design = null;
        $brief = null;
        if ($uuid = $request->input('design', $request->query('design'))) {
            $design = SavedLogoDesign::where('uuid', $uuid)->first();
            abort_unless($design && Gate::allows('view', $design), 403, 'You do not have access to that design.');
        }
        if ($uuid = $request->input('brief', $request->query('brief'))) {
            $brief = Brief::where('uuid', $uuid)->first();
            abort_unless($brief && Gate::allows('view', $brief), 403, 'You do not have access to that brief.');
        }

        return [$design, $brief];
    }
}
