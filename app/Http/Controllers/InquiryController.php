<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreInquiryRequest;
use App\Models\Inquiry;
use App\Models\Service;
use App\Models\SiteSetting;
use App\Services\TurnstileVerifier;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class InquiryController extends Controller
{
    public function create(TurnstileVerifier $turnstile): View
    {
        return view('pages.inquiries.create', [
            'settings' => SiteSetting::query()->pluck('value', 'key')->all(),
            'services' => Service::query()->active()->get(),
            'turnstile' => [
                'enabled' => $turnstile->enabled(),
                'site_key' => $turnstile->siteKey(),
            ],
        ]);
    }

    public function store(StoreInquiryRequest $request): RedirectResponse
    {
        $data = $request->safe()->only([
            'name',
            'email',
            'contact_info',
            'service_id',
            'project_brief',
            'budget_range',
        ]);
        $data['status'] = 'new';

        Inquiry::query()->create($data);

        return to_route('inquiries.create')
            ->with('status', 'Inquiry submitted. The Ajocorp team will review your brief and follow up.');
    }
}
