@extends('layouts.app')

@section('content')
    @php($brandName = $settings['brand_name'] ?? 'Ajocorp')
    @php($contactEmail = $settings['contact_email'] ?? 'hello@ajocorp.id')
    @php($contactNumber = trim($settings['contact_number'] ?? ''))
    @php($whatsappDigits = preg_replace('/\D+/', '', $contactNumber))
    @php($whatsappDigits = str_starts_with($whatsappDigits, '0') ? '62' . substr($whatsappDigits, 1) : $whatsappDigits)
    @php($contactLocation = $settings['contact_location'] ?? 'Surabaya, Indonesia')

    <section class="py-16 sm:py-20">
        <div class="mx-auto max-w-5xl px-6">
            <div class="grid gap-10 lg:grid-cols-3">
                <div class="lg:col-span-1">
                    <p class="font-mono text-xs tracking-widest text-[#00b4f0] uppercase">Contact</p>
                    <h1 class="mt-2 text-3xl font-semibold tracking-tight text-white">Start an Inquiry</h1>
                    <p class="mt-4 text-sm leading-relaxed text-slate-300">
                        Share your goals, timeline, and current setup. We review every brief directly and respond with next steps.
                    </p>

                    <div class="mt-8 space-y-4 rounded-lg border border-white/10 bg-white/[0.02] p-5 text-sm">
                        <div>
                            <p class="font-mono text-xs text-slate-400 uppercase">Direct Email</p>
                            <a href="mailto:{{ $contactEmail }}" class="mt-2 inline-flex min-h-11 w-full cursor-pointer items-center justify-between rounded-md border border-white/15 bg-[#070c16] px-3.5 py-2 text-slate-100 transition hover:border-[#00b4f0]/60 hover:text-[#00b4f0] focus:outline-2 focus:outline-offset-2 focus:outline-[#00b4f0]">
                                <span class="truncate">{{ $contactEmail }}</span>
                                <span class="ml-3 shrink-0 font-mono text-xs text-[#00b4f0]">Email</span>
                            </a>
                        </div>
                        @if ($whatsappDigits !== '')
                            <div>
                                <p class="font-mono text-xs text-slate-400 uppercase">WhatsApp</p>
                                <a href="https://wa.me/{{ $whatsappDigits }}" target="_blank" rel="noopener noreferrer" class="mt-2 inline-flex min-h-11 w-full cursor-pointer items-center justify-between rounded-md border border-[#63d471]/40 bg-[#63d471]/10 px-3.5 py-2 text-white transition hover:border-[#63d471] hover:bg-[#63d471]/15 focus:outline-2 focus:outline-offset-2 focus:outline-[#63d471]">
                                    <span class="truncate">{{ $contactNumber }}</span>
                                    <span class="ml-3 shrink-0 font-mono text-xs text-[#63d471]">Chat WA</span>
                                </a>
                            </div>
                        @endif
                        <div>
                            <p class="font-mono text-xs text-slate-400 uppercase">Base</p>
                            <p class="mt-1 text-slate-200">{{ $contactLocation }}</p>
                        </div>
                    </div>
                </div>

                <div class="lg:col-span-2 space-y-6">
                    @if ($errors->any())
                        <div role="alert" class="rounded-lg border border-rose-500/40 bg-rose-500/10 p-4 text-sm text-rose-200">
                            <p class="font-medium">Please check the highlighted fields:</p>
                            <ul class="mt-2 list-disc space-y-1 pl-5">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    @if ($whatsappDigits !== '')
                        <div class="flex flex-col gap-3 rounded-lg border border-white/10 bg-white/[0.02] px-5 py-4 sm:flex-row sm:items-center sm:justify-between">
                            <div class="text-sm">
                                <span class="font-mono text-xs tracking-widest text-[#63d471] uppercase">WhatsApp</span>
                                <p class="mt-0.5 text-slate-300">Prefer quick scoping with {{ $brandName }}? Chat {{ $contactNumber }} directly.</p>
                            </div>
                            <a href="https://wa.me/{{ $whatsappDigits }}" target="_blank" rel="noopener noreferrer" class="inline-flex min-h-11 shrink-0 cursor-pointer items-center justify-center rounded-md border border-[#63d471]/50 bg-[#63d471]/12 px-4 py-2 text-sm font-semibold text-white transition hover:border-[#63d471] hover:bg-[#63d471]/20 focus:outline-2 focus:outline-offset-4 focus:outline-[#63d471]">
                                Chat via WhatsApp
                            </a>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('inquiries.store') }}" class="space-y-5 rounded-lg border border-white/10 bg-white/[0.02] p-6 sm:p-8">
                        @csrf

                        <div class="grid gap-5 sm:grid-cols-2">
                            <div>
                                <label for="name" class="block text-sm font-medium text-slate-200">Name *</label>
                                <input id="name" name="name" type="text" value="{{ old('name') }}" required class="mt-1.5 block w-full rounded-md border border-white/15 bg-[#070c16] px-3.5 py-2 text-sm text-white placeholder-slate-500 focus:border-[#00b4f0] focus:outline-2 focus:outline-offset-2 focus:outline-[#00b4f0]">
                            </div>

                            <div>
                                <label for="email" class="block text-sm font-medium text-slate-200">Email *</label>
                                <input id="email" name="email" type="email" value="{{ old('email') }}" required class="mt-1.5 block w-full rounded-md border border-white/15 bg-[#070c16] px-3.5 py-2 text-sm text-white placeholder-slate-500 focus:border-[#00b4f0] focus:outline-2 focus:outline-offset-2 focus:outline-[#00b4f0]">
                            </div>
                        </div>

                        <div class="grid gap-5 sm:grid-cols-2">
                            <div>
                                <label for="contact_info" class="block text-sm font-medium text-slate-200">Phone / Chat Handle</label>
                                <input id="contact_info" name="contact_info" type="text" value="{{ old('contact_info') }}" placeholder="Optional WhatsApp or Telegram" class="mt-1.5 block w-full rounded-md border border-white/15 bg-[#070c16] px-3.5 py-2 text-sm text-white placeholder-slate-500 focus:border-[#00b4f0] focus:outline-2 focus:outline-offset-2 focus:outline-[#00b4f0]">
                            </div>

                            <div>
                                <label for="service_id" class="block text-sm font-medium text-slate-200">Service</label>
                                <select id="service_id" name="service_id" class="mt-1.5 block w-full rounded-md border border-white/15 bg-[#070c16] px-3.5 py-2 text-sm text-white focus:border-[#00b4f0] focus:outline-2 focus:outline-offset-2 focus:outline-[#00b4f0]">
                                    <option value="">Select a service (optional)</option>
                                    @foreach ($services as $service)
                                        <option value="{{ $service->id }}" @selected(old('service_id') == $service->id)>{{ $service->title }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div>
                            <label for="budget_range" class="block text-sm font-medium text-slate-200">Estimated Budget</label>
                            <input id="budget_range" name="budget_range" type="text" value="{{ old('budget_range') }}" placeholder="Optional range or flexible" class="mt-1.5 block w-full rounded-md border border-white/15 bg-[#070c16] px-3.5 py-2 text-sm text-white placeholder-slate-500 focus:border-[#00b4f0] focus:outline-2 focus:outline-offset-2 focus:outline-[#00b4f0]">
                        </div>

                        <div>
                            <label for="project_brief" class="block text-sm font-medium text-slate-200">Project Brief *</label>
                            <textarea id="project_brief" name="project_brief" rows="5" required placeholder="Describe what you want to build, key features, and target timeline." class="mt-1.5 block w-full rounded-md border border-white/15 bg-[#070c16] px-3.5 py-2 text-sm text-white placeholder-slate-500 focus:border-[#00b4f0] focus:outline-2 focus:outline-offset-2 focus:outline-[#00b4f0]">{{ old('project_brief') }}</textarea>
                        </div>

                        @include('partials.turnstile', ['turnstile' => $turnstile, 'turnstileFieldId' => 'turnstile_token'])

                        <div class="pt-2">
                            <button type="submit" class="rounded-md bg-gradient-to-r from-[#00b4f0] via-[#63d471] to-[#d4e134] px-5 py-2.5 text-sm font-semibold text-slate-950 transition hover:opacity-95 focus:outline-2 focus:outline-offset-4 focus:outline-[#00b4f0]">
                                Send Inquiry
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>
@endsection
