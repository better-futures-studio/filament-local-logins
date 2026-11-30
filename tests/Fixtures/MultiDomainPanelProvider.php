<?php

namespace BetterFuturesStudio\FilamentLocalLogins\Tests\Fixtures;

use BetterFuturesStudio\FilamentLocalLogins\LocalLogins;
use Filament\Panel;
use Filament\PanelProvider;
use Illuminate\Session\Middleware\StartSession;

class MultiDomainPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->id('multi')
            ->path('multi')
            ->domains(['one.test', 'two.test'])
            ->authGuard('web')
            ->middleware([StartSession::class])
            ->plugin(LocalLogins::make());
    }
}
