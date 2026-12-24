<?php

namespace App\Support;

use App\Filament\Pages\Auth\Login;
use App\Filament\Pages\Dashboard;
use Filament\Actions\CreateAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Panel;
use Filament\Support\Colors\Color;
use Filament\Support\Enums\Width;
use Filament\View\PanelsRenderHook;

/**
 * Pakai di AdminPanelProvider: return AjocorpTheme::apply($panel->default()->id('admin')...);
 */
class AjocorpTheme
{
    public static function apply(Panel $panel): Panel
    {
        Select::configureUsing(fn (Select $s) => $s->native(false));
        CreateAction::configureUsing(fn (CreateAction $a) => $a->modalWidth(Width::ThreeExtraLarge));
        EditAction::configureUsing(fn (EditAction $a) => $a->modalWidth(Width::ThreeExtraLarge));

        return $panel
            ->login(Login::class)
            ->pages([Dashboard::class])
            ->brandName('Ajocorp')
            ->font('Plus Jakarta Sans')
            ->colors(['primary' => Color::hex('#3f95aa')])
            ->maxContentWidth(Width::Full)
            ->simplePageMaxContentWidth(Width::FiveExtraLarge)
            ->globalSearchKeyBindings(['command+k', 'ctrl+k'])
            ->databaseNotifications()
            ->databaseNotificationsPolling('30s')
            ->viteTheme('resources/css/filament/admin/theme.css')
            ->renderHook(PanelsRenderHook::BODY_START, fn () => view('filament.hooks.scene'))
            ->renderHook(PanelsRenderHook::SIDEBAR_START, fn () => view('filament.hooks.theme-seg'))
            ->renderHook(PanelsRenderHook::SIDEBAR_FOOTER, fn () => view('filament.hooks.sidebar-foot'))
            ->renderHook(PanelsRenderHook::BODY_END, fn () => view('filament.hooks.tabs'));
    }
}
