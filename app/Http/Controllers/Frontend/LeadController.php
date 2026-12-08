<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreLeadRequest;
use App\Services\Leads\LeadRecorder;
use Illuminate\Http\RedirectResponse;

class LeadController extends Controller
{
    public function store(StoreLeadRequest $request, LeadRecorder $recorder): RedirectResponse
    {
        $lead = $recorder->record($request->validated(), $request);

        // Success is only reported after the lead row exists.
        return back()->with('success', 'Thanks '.$lead->name.' — your message has been received. Reference L-'.$lead->id.'. We will be in touch within one working day.');
    }
}
