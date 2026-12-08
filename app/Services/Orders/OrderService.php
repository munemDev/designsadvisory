<?php

namespace App\Services\Orders;

use App\Mail\OrderReceived;
use App\Models\Brief;
use App\Models\Order;
use App\Models\Package;
use App\Models\SavedLogoDesign;
use App\Models\User;
use App\Notifications\StaffAlert;
use App\Services\Leads\LeadRecorder;
use App\Support\Tracking;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Throwable;

class OrderService
{
    public function __construct(private PriceCalculator $prices, private LeadRecorder $leads) {}

    /**
     * Create a pending, unpaid order. Idempotent: the same idempotency key always returns the same order,
     * so double-clicks, refreshes and retries never create duplicates.
     *
     * @return array{order: Order, created: bool}
     */
    public function place(Package $package, array $data, Request $request, ?User $user, ?SavedLogoDesign $design, ?Brief $brief): array
    {
        if ($existing = Order::where('idempotency_key', $data['idempotency_key'])->first()) {
            return ['order' => $existing, 'created' => false];
        }
        $quote = $this->prices->quote($package, $data['addons'] ?? []);

        try {
            $order = DB::transaction(function () use ($package, $data, $request, $user, $design, $brief, $quote) {
                $phone = $this->leads->normalizePhone($data['phone'] ?? null, $data['country'] ?? null);
                $order = Order::create([
                    'user_id' => $user?->id,
                    'customer_name' => $data['name'], 'customer_email' => mb_strtolower($data['email']), 'customer_phone' => $phone,
                    'country' => $data['country'] ?? null, 'company' => $data['company'] ?? null,
                    'saved_logo_design_id' => $design?->id, 'brief_id' => $brief?->id,
                    'status' => 'pending', 'payment_status' => 'unpaid', 'currency' => $quote['currency'],
                    'subtotal_cents' => $quote['subtotal'], 'discount_cents' => $quote['discount'], 'tax_cents' => $quote['tax'], 'total_cents' => $quote['total'],
                    'notes' => $data['notes'] ?? null, 'idempotency_key' => $data['idempotency_key'],
                    'tracking' => Tracking::current() ?: null, 'terms_accepted_at' => now(),
                ]);
                $order->items()->create([
                    'item_type' => 'package', 'package_id' => $package->id, 'name' => $package->category->name.' — '.$package->name,
                    'unit_price_cents' => $package->price_cents, 'quantity' => 1, 'line_total_cents' => $package->price_cents,
                    'snapshot' => [
                        'slug' => $package->slug, 'category' => $package->category->slug, 'features' => $package->features->pluck('label')->all(),
                        'delivery_time' => $package->delivery_time, 'revisions' => $package->revisions,
                        'download_formats' => $package->downloadFormats(), 'png_width' => $package->meta['png_width'] ?? null,
                        'price_cents' => $package->price_cents, 'needs_price_approval' => (bool) $package->needs_price_approval,
                    ],
                ]);
                foreach ($quote['addons'] as $addon) {
                    $order->items()->create([
                        'item_type' => 'addon', 'package_addon_id' => $addon->id, 'name' => $addon->name,
                        'unit_price_cents' => $addon->price_cents, 'quantity' => 1, 'line_total_cents' => $addon->price_cents,
                        'snapshot' => ['slug' => $addon->slug, 'description' => $addon->description],
                    ]);
                }
                if ($brief && ! $brief->package_id) {
                    $brief->update(['package_id' => $package->id]);
                }
                $this->leads->recordConsents($data, $request, 'order:'.$order->id, $order->customer_email, $phone);

                return $order;
            });
        } catch (QueryException $e) {
            // Concurrent duplicate submit: the unique idempotency key won the race.
            if ($existing = Order::where('idempotency_key', $data['idempotency_key'])->first()) {
                return ['order' => $existing, 'created' => false];
            }
            throw $e;
        }

        $this->notify($order);

        return ['order' => $order, 'created' => true];
    }

    private function notify(Order $order): void
    {
        StaffAlert::send('New order '.$order->reference.' ('.$order->total().') — awaiting payment', [
            'Customer: '.$order->customer_name.' <'.$order->customer_email.'>',
            'Items: '.$order->items->pluck('name')->implode(', '),
            'Payment status: '.$order->payment_status.'. Do not start work until payment is recorded.',
        ], route('admin.orders.show', $order));
        try {
            Mail::to($order->customer_email)->queue(new OrderReceived($order));
        } catch (Throwable $e) {
            report($e);
        }
    }
}
