<?php

namespace BetterFuturesStudio\FilamentLocalLogins\Tests\Fixtures;

use BetterFuturesStudio\FilamentLocalLogins\LocalLogins;
use Filament\Panel;
use Filament\PanelProvider;
use Illuminate\Session\Middleware\StartSession;

class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->id('admin')
            ->path('admin')
            ->authGuard('web')
            ->middleware([StartSession::class])
            ->plugin(LocalLogins::make());
    }
}
