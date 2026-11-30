<?php

namespace BetterFuturesStudio\FilamentLocalLogins\Concerns;

use BetterFuturesStudio\FilamentLocalLogins\LocalLogins;
use Filament\Facades\Filament;
use Filament\Panel;
use Illuminate\Contracts\Support\Responsable;

trait HasLocalLogins
{
    /**
     * @return array<string>
     */
    public function localLoginEmails(): array
    {
        $panel = Filament::getCurrentPanel();

        if (! $this->allowsLocalLogin($panel)) {
            return [];
        }

        /** @var LocalLogins $plugin */
        $plugin = $panel->getPlugin(LocalLogins::class);

        return $plugin->getEmails($panel->getId());
    }

    public function loginUser(string $email): Responsable
    {
        $panel = Filament::getCurrentPanel();

        abort_unless($this->allowsLocalLogin($panel), 403, 'Local login is not allowed for this panel.');
        abort_unless(in_array($email, $this->localLoginEmails(), true), 403, 'This account is not configured for local login.');

        throw_unless($panel instanceof Panel, 'The panel must be an instance of '.Panel::class);

        /** @var LocalLogins $plugin */
        $plugin = $panel->getPlugin(LocalLogins::class);

        if (! $plugin->login($panel, $email)) {
            $this->throwFailureValidationException();
        }

        session()->regenerate();

        $response = app($this->getLoginResponseContract());

        throw_unless($response instanceof Responsable, 'The login response must implement '.Responsable::class);

        return $response;
    }

    protected function allowsLocalLogin(?Panel $panel): bool
    {
        if (! $panel?->hasPlugin(LocalLogins::class)) {
            return false;
        }

        $plugin = $panel->getPlugin(LocalLogins::class);

        if (! $plugin instanceof LocalLogins) {
            return false;
        }

        return $plugin->isEnabled($panel->getId());
    }

    protected function getLoginResponseContract(): string
    {
        $modernContract = 'Filament\\Auth\\Http\\Responses\\Contracts\\LoginResponse';

        if (interface_exists($modernContract)) {
            return $modernContract;
        }

        return 'Filament\\Http\\Responses\\Auth\\Contracts\\LoginResponse';
    }
}
