<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Brief;
use App\Models\DesignerApplication;
use App\Models\Lead;
use App\Models\Order;
use App\Models\Package;
use App\Models\SavedLogoDesign;
use App\Models\SupportRequest;
use App\Models\Testimonial;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $since = now()->subDays(30);

        return view('admin.dashboard', [
            'stats' => [
                ['New leads', Lead::where('status', 'new')->count(), route('admin.leads.index', ['status' => 'new'])],
                ['Orders awaiting payment', Order::whereIn('payment_status', ['unpaid', 'pending'])->where('status', '!=', 'cancelled')->count(), route('admin.orders.index', ['payment_status' => 'pending'])],
                ['Submitted briefs', Brief::where('status', 'submitted')->count(), route('admin.briefs.index', ['status' => 'submitted'])],
                ['Designer applications', DesignerApplication::where('status', 'pending')->count(), route('admin.designer-applications.index')],
                ['Open support requests', SupportRequest::where('status', 'open')->count(), route('admin.support.index')],
                ['Logo designs saved (30 days)', SavedLogoDesign::where('created_at', '>=', $since)->count(), route('admin.designs.index')],
            ],
            'revenue' => Order::where('payment_status', 'paid')->where('paid_at', '>=', $since)->sum('total_cents'),
            'leads' => Lead::latest()->limit(6)->get(),
            'orders' => Order::latest()->limit(6)->get(),
            'warnings' => array_filter([
                Package::where('is_active', true)->where('needs_price_approval', true)->exists() ? ['Some package prices are still unconfirmed (imported from the reference audit).', route('admin.resources.index', 'packages')] : null,
                \App\Models\Page::where('needs_legal_review', true)->exists() ? ['Legal pages still need review by a qualified professional.', route('admin.resources.index', 'pages')] : null,
                \App\Models\PortfolioItem::where('is_placeholder', true)->where('is_published', true)->exists() ? ['Placeholder portfolio artwork is published. Replace it with approved real work before launch.', route('admin.resources.index', 'portfolio')] : null,
                Testimonial::where('is_placeholder', true)->exists() ? ['Placeholder testimonials exist (hidden in production).', route('admin.resources.index', 'testimonials')] : null,
                config('services.payments.driver') !== 'stripe' ? ['Online payments are not configured — orders are created as pending and paid offline.', route('admin.settings.edit')] : null,
                ! config('brand.indexing') ? ['Search engine indexing is OFF (SEO_INDEXING=false).', null] : null,
            ]),
        ]);
    }
}
