@extends('layouts.app')

@section('title', 'Start a project · AjoClub')

@section('content')
    @php
        $brandName = ($settings['brand_name'] ?? 'AjoClub') === 'Ajocorp' ? 'AjoClub' : ($settings['brand_name'] ?? 'AjoClub');
        $contactEmail = $settings['contact_email'] ?? 'hello@ajocorp.id';
        $contactNumber = trim((string) ($settings['contact_number'] ?? ''));
        $contactLocation = $settings['contact_location'] ?? 'Surabaya, Indonesia';
        $whatsapp = null;

        if ($contactNumber !== '') {
            try {
                $whatsapp = \App\Domain\ValueObjects\WhatsAppNumber::tryFrom($contactNumber);
            } catch (\App\Domain\Exceptions\InvalidValueException) {
                $whatsapp = null;
            }
        }
    @endphp

    <section class="py-14 sm:py-20">
        <div class="mx-auto max-w-6xl px-[var(--gutter)]">
            <div class="grid gap-10 lg:grid-cols-[minmax(0,1.15fr)_minmax(0,0.85fr)] lg:items-start">
                <div class="min-w-0">
                    <p class="font-mono text-[11px] font-medium tracking-[0.18em] text-[var(--accent-deep)] uppercase">
                        Project brief
                    </p>
                    <h1 class="mt-2.5 text-[clamp(2rem,4vw,3.4rem)] font-bold tracking-[-0.04em]">
                        Start a project
                    </h1>
                    <p class="mt-3 max-w-[56ch] text-base leading-relaxed text-[var(--ink-soft)]">
                        Tell us what you want to build, who will use it, and when you need it. You get a written reply within one business day.
                    </p>

                    <div class="ajo-bezel-shell mt-8">
                        <div class="ajo-bezel-core p-6 sm:p-8">
                            @if ($errors->any())
                                <div role="alert" class="mb-6 rounded-[var(--radius-sm)] border border-[var(--color-danger)]/40 bg-[var(--color-danger)]/8 p-4 text-sm text-[var(--ink)]">
                                    <p class="font-semibold text-[var(--color-danger)]">Check the highlighted fields:</p>
                                    <ul class="mt-2 list-disc space-y-1 pl-5">
                                        @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif

                            <form method="POST" action="{{ route('inquiries.store') }}" class="space-y-5" data-single-flight-form>
                                @csrf

                                <div class="grid gap-5 sm:grid-cols-2">
                                    <div>
                                        <label for="name" class="block text-sm font-medium text-[var(--color-ink-primary)]">Name *</label>
                                        <input
                                            id="name"
                                            name="name"
                                            type="text"
                                            value="{{ old('name') }}"
                                            required
                                            aria-invalid="{{ $errors->has('name') ? 'true' : 'false' }}"
                                            placeholder="Your full name"
                                            class="ajo-input mt-1.5"
                                        >
                                        @error('name')
                                            <p class="mt-1.5 text-xs text-[var(--color-danger)]">{{ $message }}</p>
                                        @enderror
                                    </div>

                                    <div>
                                        <label for="email" class="block text-sm font-medium text-[var(--color-ink-primary)]">Email *</label>
                                        <input
                                            id="email"
                                            name="email"
                                            type="email"
                                            value="{{ old('email') }}"
                                            required
                                            aria-invalid="{{ $errors->has('email') ? 'true' : 'false' }}"
                                            placeholder="you@company.com"
                                            class="ajo-input mt-1.5"
                                        >
                                        @error('email')
                                            <p class="mt-1.5 text-xs text-[var(--color-danger)]">{{ $message }}</p>
                                        @enderror
                                    </div>
                                </div>

                                <div class="grid gap-5 sm:grid-cols-2">
                                    <div>
                                        <label for="contact_info" class="block text-sm font-medium text-[var(--color-ink-primary)]">Phone / Chat Handle</label>
                                        <input
                                            id="contact_info"
                                            name="contact_info"
                                            type="text"
                                            value="{{ old('contact_info') }}"
                                            aria-invalid="{{ $errors->has('contact_info') ? 'true' : 'false' }}"
                                            placeholder="Optional WhatsApp or Telegram"
                                            class="ajo-input mt-1.5"
                                        >
                                    </div>

                                    <div>
                                        <label for="service_id" class="block text-sm font-medium text-[var(--color-ink-primary)]">Service</label>
                                        <select
                                            id="service_id"
                                            name="service_id"
                                            aria-invalid="{{ $errors->has('service_id') ? 'true' : 'false' }}"
                                            class="ajo-input mt-1.5 pr-10"
                                        >
                                            <option value="">Select a service (optional)</option>
                                            @foreach ($services as $service)
                                                <option value="{{ $service->id }}" @selected((string) old('service_id', $selectedServiceId ?? '') === (string) $service->id)>
                                                    {{ $service->title }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('service_id')
                                            <p class="mt-1.5 text-xs text-[var(--color-danger)]">{{ $message }}</p>
                                        @enderror
                                    </div>
                                </div>

                                <div>
                                    <label for="budget_range" class="block text-sm font-medium text-[var(--color-ink-primary)]">Estimated Budget</label>
                                    <input
                                        id="budget_range"
                                        name="budget_range"
                                        type="text"
                                        value="{{ old('budget_range') }}"
                                        placeholder="Optional range or flexible"
                                        class="ajo-input mt-1.5"
                                    >
                                </div>

                                <div>
                                    <label for="project_brief" class="block text-sm font-medium text-[var(--color-ink-primary)]">Project Brief *</label>
                                    <textarea
                                        id="project_brief"
                                        name="project_brief"
                                        rows="5"
                                        required
                                        aria-invalid="{{ $errors->has('project_brief') ? 'true' : 'false' }}"
                                        placeholder="What should the system do? Who uses it? Any deadline?"
                                        class="ajo-input mt-1.5 min-h-36 resize-y"
                                    >{{ old('project_brief') }}</textarea>
                                    @error('project_brief')
                                        <p class="mt-1.5 text-xs text-[var(--color-danger)]">{{ $message }}</p>
                                    @enderror
                                </div>

                                @include('partials.turnstile', ['turnstile' => $turnstile, 'turnstileFieldId' => 'turnstile_token'])

                                <div class="pt-2">
                                    <x-ajocorp.island-button
                                        type="submit"
                                        icon="arrow-up-right"
                                        loading="Sending..."
                                    >
                                        Send project brief
                                    </x-ajocorp.island-button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <aside class="min-w-0 space-y-6 lg:sticky lg:top-28">
                    <div class="ajo-bezel-shell" data-spotlight="true">
                        <div class="ajo-bezel-core p-6">
                            <p class="font-mono text-xs tracking-[0.16em] text-[var(--color-accent-cyan)] uppercase">
                                Or contact us directly
                            </p>

                            <div class="mt-5 space-y-4">
                                <div>
                                    <p class="font-mono text-[11px] text-[var(--color-ink-muted)] uppercase">Email</p>
                                    <a
                                        href="mailto:{{ $contactEmail }}"
                                        class="mt-1.5 inline-flex min-h-11 w-full items-center justify-between gap-3 rounded-[var(--radius-sm)] border border-[var(--color-border-strong)] bg-[var(--color-canvas-void)] px-3.5 py-2 text-sm text-[var(--color-ink-primary)] transition hover:border-[var(--color-accent-cyan)]"
                                    >
                                        <span class="truncate">{{ $contactEmail }}</span>
                                        <x-ajocorp.icon name="envelope-simple" class="h-4 w-4 shrink-0 text-[var(--color-accent-cyan)]" />
                                    </a>
                                </div>

                                @if ($whatsapp)
                                    <div>
                                        <p class="font-mono text-[11px] text-[var(--color-ink-muted)] uppercase">WhatsApp</p>
                                        <a
                                            href="{{ $whatsapp->toChatUrl() }}"
                                            target="_blank"
                                            rel="noopener noreferrer"
                                            class="mt-1.5 inline-flex min-h-11 w-full items-center justify-between gap-3 rounded-[var(--radius-sm)] border border-[var(--color-success)]/45 bg-[var(--color-success)]/8 px-3.5 py-2 text-sm font-medium text-[var(--ink)] transition hover:border-[var(--color-success)]"
                                        >
                                            <span class="truncate">{{ $contactNumber }}</span>
                                            <x-ajocorp.icon name="chat-circle-text" class="h-4 w-4 shrink-0 text-[var(--color-accent-emerald)]" />
                                        </a>
                                    </div>
                                @endif

                                <div class="border-t border-[var(--color-border-subtle)] pt-4">
                                    <p class="font-mono text-[11px] text-[var(--color-ink-muted)] uppercase">Base</p>
                                    <p class="mt-1 text-sm text-[var(--color-ink-secondary)]">{{ $contactLocation }}</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="ajo-bezel-shell">
                        <div class="ajo-bezel-core p-6">
                            <p class="font-mono text-xs tracking-[0.16em] text-[var(--color-accent-emerald)] uppercase">
                                What happens next
                            </p>
                            <ol class="mt-4 space-y-3.5 text-sm text-[var(--color-ink-secondary)]">
                                <li class="flex gap-3">
                                    <span class="font-mono text-xs text-[var(--color-accent-cyan)]">01</span>
                                    <span>We read your brief and reply within one business day with questions or a next step.</span>
                                </li>
                                <li class="flex gap-3">
                                    <span class="font-mono text-xs text-[var(--color-accent-cyan)]">02</span>
                                    <span>If it fits, we book a short call to confirm scope, timeline, and cost.</span>
                                </li>
                                <li class="flex gap-3">
                                    <span class="font-mono text-xs text-[var(--color-accent-cyan)]">03</span>
                                    <span>We send a written plan with fixed phases before any work starts.</span>
                                </li>
                            </ol>
                        </div>
                    </div>

                    <div class="ajo-bezel-shell">
                        <div class="ajo-bezel-core overflow-hidden">
                            <p class="border-b border-[var(--color-border-subtle)] bg-[var(--color-canvas-base)] px-6 py-3 font-mono text-xs tracking-[0.16em] text-[var(--color-ink-muted)] uppercase">
                                Studio
                            </p>
                            <dl class="divide-y divide-[var(--color-border-subtle)] text-sm">
                                <div class="flex items-center justify-between gap-3 px-6 py-3">
                                    <dt class="text-[var(--color-ink-muted)]">Base</dt>
                                    <dd class="text-right font-medium text-[var(--color-ink-primary)]">{{ $settings['contact_location'] ?? 'Surabaya, Indonesia' }}</dd>
                                </div>
                                <div class="flex items-center justify-between gap-3 px-6 py-3">
                                    <dt class="text-[var(--color-ink-muted)]">Reply within</dt>
                                    <dd class="text-right font-medium text-[var(--color-ink-primary)]">1 business day</dd>
                                </div>
                                <div class="flex items-center justify-between gap-3 px-6 py-3">
                                    <dt class="text-[var(--color-ink-muted)]">Working with</dt>
                                    <dd class="text-right font-medium text-[var(--color-ink-primary)]">Direct with the builder</dd>
                                </div>
                            </dl>
                        </div>
                    </div>
                </aside>
            </div>
        </div>
    </section>
@endsection

