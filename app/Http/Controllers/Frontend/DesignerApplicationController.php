<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreDesignerApplicationRequest;
use App\Models\DesignerApplication;
use App\Models\Faq;
use App\Notifications\StaffAlert;
use App\Services\Leads\LeadRecorder;
use App\Support\Seo;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DesignerApplicationController extends Controller
{
    public function index(): View
    {
        Seo::set(['title' => 'Join Our Design Team', 'description' => 'Logo, brand, web and motion designers: apply to work on real client briefs with our studio.',
            'breadcrumbs' => [['Home', route('home')], ['Designers']]]);

        return view('designers.index', [
            'specialties' => DesignerApplication::SPECIALTIES,
            'experience' => DesignerApplication::EXPERIENCE,
            'faqs' => Faq::published()->where('group', 'designers')->get(),
        ]);
    }

    public function store(StoreDesignerApplicationRequest $request, LeadRecorder $leads): RedirectResponse
    {
        $data = $request->validated();
        $app = DB::transaction(function () use ($data, $request, $leads) {
            $paths = [];
            foreach ($request->file('files', []) as $file) {
                // Private disk: samples are only viewable by staff through the admin.
                $paths[] = ['path' => $file->store('designer-applications', 'local'), 'name' => mb_substr($file->getClientOriginalName(), 0, 120), 'size' => $file->getSize()];
            }

            return DesignerApplication::create([
                'full_name' => $data['full_name'], 'email' => mb_strtolower($data['email']),
                'phone' => $leads->normalizePhone($data['phone'] ?? null, $data['country']), 'country' => $data['country'],
                'experience' => $data['experience'], 'specialties' => array_values($data['specialties']),
                'portfolio_url' => $data['portfolio_url'] ?? null, 'introduction' => $data['introduction'],
                'files' => $paths ?: null, 'status' => 'pending', 'user_id' => $request->user()?->id, 'terms_accepted_at' => now(),
            ]);
        });

        StaffAlert::send('New designer application: '.$app->full_name, [
            'Experience: '.(DesignerApplication::EXPERIENCE[$app->experience] ?? $app->experience),
            'Specialties: '.collect($app->specialties)->map(fn ($s) => DesignerApplication::SPECIALTIES[$s] ?? $s)->implode(', '),
        ], route('admin.designer-applications.show', $app));

        return redirect()->route('designers.index')->with('success', 'Thank you, '.$app->full_name.'. Your application (ref. D-'.$app->id.') has been received. Our creative team reviews every application and will email you either way.');
    }
}
