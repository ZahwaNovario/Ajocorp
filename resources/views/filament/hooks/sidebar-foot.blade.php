@auth
    @php($helpEmail = config('admin.email') ?: 'hello@ajocorp.id')
    <div class="ajo-rail-foot">
        <span class="ajo-rail-div" aria-hidden="true"></span>
        <a class="ajo-rail-btn" href="mailto:{{ $helpEmail }}" aria-label="Help" title="Help">
            <x-filament::icon icon="heroicon-o-question-mark-circle" class="h-[22px] w-[22px]" />
        </a>
        <form method="POST" action="{{ route('filament.admin.auth.logout') }}" class="ajo-rail-form">
            @csrf
            <button type="submit" class="ajo-rail-btn" aria-label="Sign out" title="Sign out">
                <x-filament::icon icon="heroicon-o-arrow-right-on-rectangle" class="h-[22px] w-[22px]" />
            </button>
        </form>
    </div>
@endauth
