@props([
    'settings' => [],
])

@php
$brandName = $settings['brand_name'] ?? 'AjoClub';
$brandName = $brandName === 'Ajocorp' ? 'AjoClub' : $brandName;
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

<footer class="ajo-curtain-footer">
    <div class="mx-auto flex min-h-[72svh] max-w-[var(--container-max)] flex-col justify-between px-[var(--gutter)] pt-16 pb-8 sm:pt-24">
        <div class="grid gap-12 lg:grid-cols-[minmax(0,1.25fr)_minmax(0,0.75fr)] lg:items-end">
            <div class="min-w-0">
                <h2 class="max-w-[15ch] text-3xl font-bold text-balance text-[var(--obsidian-ink)] sm:text-5xl lg:text-6xl">
                    Tell us what you need built.
                </h2>
                <p class="mt-5 max-w-[42ch] text-base leading-relaxed text-[var(--obsidian-soft)]">
                    Send a short brief. You get a written reply within one business day.
                </p>
                <div class="mt-8 flex flex-wrap items-center gap-3">
                    <x-ajocorp.island-button href="{{ route('inquiries.create') }}" magnetic icon="arrow-up-right" class="!bg-[var(--accent-on-dark)] !text-[var(--obsidian)] hover:!bg-[var(--obsidian-ink)] hover:!text-[var(--obsidian)]">
                        Start a project
                    </x-ajocorp.island-button>
                    @if ($whatsapp)
                        <x-ajocorp.island-button
                            href="{{ $whatsapp->toChatUrl() }}"
                            variant="secondary"
                            target="_blank"
                            rel="noopener noreferrer"
                            icon="chat-circle-text"
                            class="!border-white/25 !text-[var(--obsidian-ink)] hover:!border-white hover:!bg-white/10"
                        >
                            WhatsApp {{ $contactNumber }}
                        </x-ajocorp.island-button>
                    @endif
                </div>
            </div>

            <div class="grid min-w-0 grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-1">
                <div class="border-t border-[var(--obsidian-rule)] pt-4">
                    <p class="font-mono text-[10px] tracking-[0.16em] text-[var(--obsidian-muted)] uppercase">Email</p>
                    <a href="mailto:{{ $contactEmail }}" class="mt-2 inline-flex items-center gap-2 text-sm font-medium text-[var(--obsidian-ink)] transition hover:text-[var(--accent-on-dark)]">
                        <x-ajocorp.icon name="envelope-simple" class="h-4 w-4 text-[var(--accent-on-dark)]" />
                        <span>{{ $contactEmail }}</span>
                    </a>
                </div>

                <div class="border-t border-[var(--obsidian-rule)] pt-4">
                    <p class="font-mono text-[10px] tracking-[0.16em] text-[var(--obsidian-muted)] uppercase">Base</p>
                    <p class="mt-2 inline-flex items-center gap-2 text-sm text-[var(--obsidian-soft)]">
                        <x-ajocorp.icon name="map-pin" class="h-4 w-4 text-[var(--accent-on-dark)]" />
                        <span>{{ $contactLocation }}</span>
                    </p>
                </div>

                <div class="border-t border-[var(--obsidian-rule)] pt-4">
                    <p class="font-mono text-[10px] tracking-[0.16em] text-[var(--obsidian-muted)] uppercase">Pages</p>
                    <div class="mt-2 flex flex-wrap gap-x-5 gap-y-2 text-sm text-[var(--obsidian-soft)]">
                        <a href="{{ route('catalog.index') }}" class="transition hover:text-[var(--obsidian-ink)]">Catalog</a>
                        <a href="{{ route('services.index') }}" class="transition hover:text-[var(--obsidian-ink)]">Services</a>
                        <a href="{{ route('process.index') }}" class="transition hover:text-[var(--obsidian-ink)]">Process</a>
                        <a href="{{ route('studio.index') }}" class="transition hover:text-[var(--obsidian-ink)]">Studio</a>
                        <a href="{{ route('projects.index') }}" class="transition hover:text-[var(--obsidian-ink)]">Work</a>
                        <a href="{{ route('inquiries.create') }}" class="transition hover:text-[var(--obsidian-ink)]">Contact</a>
                    </div>
                </div>
            </div>
        </div>

        <div class="mt-16">
            <p class="ajo-footer-word" aria-hidden="true">{{ strtoupper($brandName) }}</p>
            <div class="mt-4 border-t border-[var(--obsidian-rule)] pt-5 font-mono text-[11px] text-[var(--obsidian-muted)]">
                <span>&copy; {{ date('Y') }} {{ $brandName }} · {{ $contactLocation }}</span>
            </div>
        </div>
    </div>
</footer>
