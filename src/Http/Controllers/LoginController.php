<?php

namespace BetterFuturesStudio\FilamentLocalLogins\Http\Controllers;

use BetterFuturesStudio\FilamentLocalLogins\LocalLogins;
use Filament\Facades\Filament;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class LoginController
{
    public function __invoke(Request $request): RedirectResponse
    {
        $panel = Filament::getCurrentPanel();
        $plugin = $panel?->hasPlugin(LocalLogins::class) ? $panel->getPlugin(LocalLogins::class) : null;
        $email = $request->query('email');

        abort_unless(
            ($plugin instanceof LocalLogins) && $plugin->isEnabled($panel->getId()) && is_string($email) && in_array($email, $plugin->getEmails($panel->getId()), true),
            403,
            'This account is not configured for local login.',
        );

        abort_unless($plugin->login($panel, $email), 403, 'This account cannot access the panel.');

        $request->session()->regenerate();

        return redirect()->intended($panel->getUrl() ?? url($panel->getPath()));
    }
}
