<?php

namespace App\Http\Controllers;

use App\Application\Commands\SubmitInquiryCommand;
use App\Application\DTOs\SubmitInquiryData;
use App\Application\Handlers\GetInquiryFormHandler;
use App\Application\Handlers\SubmitInquiryHandler;
use App\Http\Requests\StoreInquiryRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class InquiryController extends Controller
{
    public function create(Request $request, GetInquiryFormHandler $handler): View
    {
        $serviceSlug = $request->query('service');

        return view('pages.inquiries.create', $handler->handle(
            preselectedServiceSlug: is_string($serviceSlug) ? $serviceSlug : null,
        ));
    }

    public function store(StoreInquiryRequest $request, SubmitInquiryHandler $handler): RedirectResponse
    {
        $validated = $request->validated();

        $handler->handle(new SubmitInquiryCommand(new SubmitInquiryData(
            name: (string) $validated['name'],
            email: (string) $validated['email'],
            contactInfo: isset($validated['contact_info']) ? (string) $validated['contact_info'] : null,
            serviceId: isset($validated['service_id']) ? (int) $validated['service_id'] : null,
            projectBrief: (string) $validated['project_brief'],
            budgetRange: isset($validated['budget_range']) ? (string) $validated['budget_range'] : null,
        )));

        return to_route('inquiries.create')
            ->with('status', 'Inquiry submitted. The Ajocorp team will review your brief and follow up.');
    }
}
