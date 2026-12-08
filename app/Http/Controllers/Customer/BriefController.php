<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Brief;
use App\Support\Seo;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BriefController extends Controller
{
    public function index(Request $request): View
    {
        Seo::set(['title' => 'Your briefs', 'noindex' => true]);

        return view('account.briefs', ['briefs' => Brief::where('user_id', $request->user()->id)->with('package')->latest('updated_at')->paginate(10)]);
    }
}
