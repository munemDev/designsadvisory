<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SavedLogoDesign;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DesignController extends Controller
{
    public function index(Request $request): View
    {
        $q = SavedLogoDesign::query()->with(['user', 'industry'])->withCount('orders')->latest('updated_at');
        if ($t = trim((string) $request->query('q'))) {
            $q->where('business_name', 'like', "%$t%");
        }

        return view('admin.designs.index', ['designs' => $q->paginate(24)->withQueryString()]);
    }
}
