@auth
    @php($items = collect(\Filament\Facades\Filament::getNavigation())->flatMap(fn ($g) => $g->getItems())->values())
    <nav class="ajo-tabs" aria-label="Quick navigation">
        @foreach ($items->take(4) as $item)
            <a href="{{ $item->getUrl() }}" @class(['on' => $item->isActive()])>
                @if ($icon = $item->getIcon())<x-filament::icon :icon="$icon" class="h-5 w-5" />@endif
                <span>{{ \Illuminate\Support\Str::limit($item->getLabel(), 9, '') }}</span>
            </a>
        @endforeach
        @if ($items->count() > 4)
            <button type="button" x-data x-on:click="$store.sidebar.open()"><x-filament::icon icon="heroicon-o-ellipsis-horizontal" class="h-5 w-5" /><span>More</span></button>
        @endif
    </nav>
@endauth
