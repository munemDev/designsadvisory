<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Designer;
use App\Models\DownloadableAsset;
use App\Models\Order;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function index(Request $request): View
    {
        $q = Order::query()->with('items')->latest();
        foreach (['status', 'payment_status'] as $f) {
            if ($v = $request->query($f)) {
                $v === 'pending' && $f === 'payment_status' ? $q->whereIn('payment_status', ['unpaid', 'pending']) : $q->where($f, $v);
            }
        }
        if ($t = trim((string) $request->query('q'))) {
            $q->where(fn ($w) => $w->where('reference', 'like', "%$t%")->orWhere('customer_email', 'like', "%$t%")->orWhere('customer_name', 'like', "%$t%"));
        }

        return view('admin.orders.index', ['orders' => $q->paginate(25)->withQueryString(), 'statuses' => Order::STATUSES, 'paymentStatuses' => Order::PAYMENT_STATUSES]);
    }

    public function show(Order $order): View
    {
        return view('admin.orders.show', [
            'order' => $order->load(['items', 'payments.recordedBy', 'assets', 'design', 'brief', 'designer.user', 'user']),
            'designers' => Designer::where('status', 'active')->with('user')->get(),
            'statuses' => Order::STATUSES,
        ]);
    }

    public function update(Request $request, Order $order): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', Rule::in(Order::STATUSES)],
            'designer_id' => ['nullable', Rule::exists('designers', 'id')],
            'admin_notes' => ['nullable', 'string', 'max:5000'],
        ]);
        if (in_array($data['status'], ['in_progress', 'delivered', 'completed'], true) && ! $order->isPaid()) {
            return back()->with('error', 'Work statuses require a confirmed payment. Record the payment first.');
        }
        $order->update($data);

        return back()->with('success', 'Order updated.');
    }

    /** Record an offline payment (bank transfer, payment link) — the only manual way an order becomes paid. */
    public function recordPayment(Request $request, Order $order): RedirectResponse
    {
        abort_if($order->isPaid(), 422, 'This order is already paid.');
        $data = $request->validate([
            'amount' => ['required', 'numeric', 'min:0.01'],
            'gateway_reference' => ['required', 'string', 'max:120'],
            'method' => ['required', Rule::in(['bank_transfer', 'payment_link', 'card_terminal', 'other'])],
            'confirm' => ['accepted'],
        ], ['confirm.accepted' => 'Confirm that the funds have been received.', 'gateway_reference.required' => 'Enter the transaction or receipt reference.']);
        $cents = (int) round($data['amount'] * 100);
        if ($cents !== $order->total_cents) {
            return back()->withErrors(['amount' => 'Amount must equal the order total ('.$order->total().'). Partial payments are not supported.'])->withInput();
        }
        DB::transaction(function () use ($order, $data, $cents, $request) {
            $order->payments()->create([
                'gateway' => 'manual', 'gateway_reference' => $data['gateway_reference'], 'status' => 'succeeded', 'amount_cents' => $cents,
                'currency' => $order->currency, 'payload' => ['method' => $data['method']], 'recorded_by' => $request->user()->id,
            ]);
            $order->update(['payment_status' => 'paid', 'paid_at' => now()]);
        });
        event(new \App\Events\OrderPaid($order));

        return back()->with('success', 'Payment recorded. The order is now paid.');
    }

    public function uploadAsset(Request $request, Order $order): RedirectResponse
    {
        $data = $request->validate(['label' => ['required', 'string', 'max:120'], 'file' => ['required', 'file', 'max:51200', 'mimes:zip,pdf,png,jpg,jpeg,svg,ai,eps,mp4,mov,psd']]);
        $file = $request->file('file');
        $order->assets()->create([
            'label' => $data['label'], 'path' => $file->store('deliverables/'.$order->uuid, 'local'),
            'mime' => $file->getMimeType(), 'size' => $file->getSize(), 'uploaded_by' => $request->user()->id,
        ]);

        return back()->with('success', 'File uploaded. The customer can download it once the order is paid.');
    }

    public function destroyAsset(Order $order, DownloadableAsset $asset): RedirectResponse
    {
        abort_unless($asset->order_id === $order->id, 404);
        Storage::disk('local')->delete($asset->path);
        $asset->delete();

        return back()->with('success', 'File removed.');
    }
}
