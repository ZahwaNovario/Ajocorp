<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreInquiryRequest;
use App\Models\Inquiry;
use App\Models\Service;
use App\Models\SiteSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class InquiryController extends Controller
{
    public function create(): View
    {
        return view('pages.inquiries.create', [
            'settings' => SiteSetting::query()->pluck('value', 'key')->all(),
            'services' => Service::query()->active()->get(),
        ]);
    }

    public function store(StoreInquiryRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['status'] = 'new';

        Inquiry::query()->create($data);

        return to_route('inquiries.create')
            ->with('status', 'Inquiry submitted. The Ajocorp team will review your brief and follow up.');
    }
}
