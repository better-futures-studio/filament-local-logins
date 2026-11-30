<?php

namespace BetterFuturesStudio\FilamentLocalLogins;

use BetterFuturesStudio\FilamentLocalLogins\Filament\Pages\Auth\LoginPage;
use BetterFuturesStudio\FilamentLocalLogins\Http\Controllers\LoginController;
use Closure;
use Filament\Contracts\Plugin;
use Filament\Models\Contracts\FilamentUser;
use Filament\Panel;
use Filament\View\PanelsRenderHook;
use Illuminate\Auth\EloquentUserProvider;
use Illuminate\Auth\SessionGuard;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Contracts\View\Factory as ViewFactory;
use Illuminate\Routing\Middleware\ValidateSignature;
use Illuminate\Support\Facades\Route;
use LogicException;

class LocalLogins implements Plugin
{
    public function getId(): string
    {
        return self::class;
    }

    public function register(Panel $panel): void
    {
        if (! $this->isEnabled($panel->getId())) {
            return;
        }

        $existingRoutes = $panel->getRoutes();

        $panel
            ->login(config("filament-local-logins.panels.{$panel->getId()}.login_page", LoginPage::class))
            ->renderHook(
                PanelsRenderHook::AUTH_LOGIN_FORM_BEFORE,
                fn () => app(ViewFactory::class)->make('filament-local-logins::login-buttons'), // @phpstan-ignore argument.type (package view registered at runtime)
            )
            ->routes(fn (Panel $panel) => $this->registerRoutes($panel, $existingRoutes));
    }

    protected function registerRoutes(Panel $panel, mixed $existingRoutes): void
    {
        if ($existingRoutes instanceof Closure) {
            $existingRoutes($panel);
        }

        Route::get('local-login', LoginController::class)
            ->middleware(ValidateSignature::class)
            ->name('local-login');
    }

    public function boot(Panel $panel): void
    {
        //
    }

    public static function make(): static
    {
        return app(static::class);
    }

    public static function get(): static
    {
        /** @var static $plugin */
        $plugin = filament(app(static::class)->getId());

        return $plugin;
    }

    public function isEnabled(string $panelId): bool
    {
        return (bool) config("filament-local-logins.panels.{$panelId}.enabled") && ($this->getEmails($panelId) !== []);
    }

    public function shouldCreateUsers(string $panelId): bool
    {
        return (bool) config("filament-local-logins.panels.{$panelId}.create_users", false);
    }

    /**
     * @return list<string>
     */
    public function getEmails(string $panelId): array
    {
        return array_keys($this->getAccounts($panelId));
    }

    public function getFactoryState(string $panelId, string $email): ?string
    {
        return $this->getAccounts($panelId)[$email] ?? null;
    }

    /**
     * @return array<string, string|null>
     */
    public function getAccounts(string $panelId): array
    {
        $configuredAccounts = config("filament-local-logins.panels.{$panelId}.emails", []);

        if (! is_array($configuredAccounts)) {
            return [];
        }

        $accounts = [];

        foreach ($configuredAccounts as $configuredAccount) {
            if (! is_string($configuredAccount)) {
                continue;
            }

            [$email, $state] = array_pad(array_map('trim', explode(':', $configuredAccount, 2)), 2, '');

            if (($email === '') || array_key_exists($email, $accounts)) {
                continue;
            }

            $accounts[$email] = ($state === '') ? null : $state;
        }

        return $accounts;
    }

    public function login(Panel $panel, string $email): bool
    {
        $guard = $panel->auth();
        throw_unless($guard instanceof SessionGuard, 'The guard must be an instance of '.SessionGuard::class);

        $provider = $guard->getProvider();
        throw_unless($provider instanceof EloquentUserProvider, 'The provider must be an instance of '.EloquentUserProvider::class);

        $modelClass = $provider->getModel();
        $user = $provider->retrieveByCredentials(['email' => $email]);

        if ((! $user instanceof $modelClass) && $this->shouldCreateUsers($panel->getId())) {
            $user = $this->createUser($modelClass, $email, $this->getFactoryState($panel->getId(), $email));
        }

        if (! $user instanceof Authenticatable) {
            return false;
        }

        if (($user instanceof FilamentUser) && (! $user->canAccessPanel($panel))) {
            return false;
        }

        $guard->login($user);

        return true;
    }

    protected function createUser(string $modelClass, string $email, ?string $state): Authenticatable
    {
        throw_unless(
            method_exists($modelClass, 'factory'),
            LogicException::class,
            "{$modelClass} must use the HasFactory trait to create local login users.",
        );

        $factory = $modelClass::factory();

        if ($state !== null) {
            throw_unless(
                method_exists($factory, $state),
                LogicException::class,
                $factory::class." has no [{$state}] state.",
            );

            $factory = $factory->{$state}();
        }

        $user = $factory->create(['email' => $email])->refresh();

        throw_unless($user instanceof Authenticatable, LogicException::class, "{$modelClass} must be authenticatable.");

        return $user;
    }
}
