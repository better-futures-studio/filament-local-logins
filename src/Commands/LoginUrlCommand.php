<?php

namespace BetterFuturesStudio\FilamentLocalLogins\Commands;

use BetterFuturesStudio\FilamentLocalLogins\LocalLogins;
use Filament\Facades\Filament;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\URL;

class LoginUrlCommand extends Command
{
    protected $signature = 'local-logins:url
        {email? : A configured local login email. Defaults to the first one}
        {--panel=admin : The panel ID}
        {--minutes=5 : How long the URL stays valid}
        {--domain= : The panel domain to use. Defaults to the first one}';

    protected $description = 'Print a signed URL that logs in as a local login account';

    public function handle(): int
    {
        $panelId = (string) $this->option('panel');
        $panel = Filament::getPanels()[$panelId] ?? null;
        $plugin = $panel?->hasPlugin(LocalLogins::class) ? $panel->getPlugin(LocalLogins::class) : null;

        if ((! $plugin instanceof LocalLogins) || (! $plugin->isEnabled($panelId))) {
            $this->error("Local logins are not enabled for the [{$panelId}] panel.");

            return self::FAILURE;
        }

        $emails = $plugin->getEmails($panelId);
        $email = $this->argument('email') ?? $emails[0];

        if (! in_array($email, $emails, true)) {
            $this->error("[{$email}] is not configured for local login on the [{$panelId}] panel.");

            return self::FAILURE;
        }

        $domains = $panel->getDomains();
        $domain = $this->option('domain') ?? ($domains[0] ?? null);

        if (($domain !== null) && (! in_array($domain, $domains, true))) {
            $this->error("[{$domain}] is not a domain of the [{$panelId}] panel.");

            return self::FAILURE;
        }

        if (($domain !== null) && method_exists(Filament::getFacadeRoot(), 'currentDomain')) {
            Filament::currentDomain($domain);
        }

        $this->line(URL::temporarySignedRoute(
            $panel->generateRouteName('local-login'),
            now()->addMinutes((int) $this->option('minutes')),
            ['email' => $email],
        ));

        return self::SUCCESS;
    }
}
