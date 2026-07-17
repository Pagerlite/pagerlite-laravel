<?php

declare(strict_types=1);

namespace Pagerlite\Laravel\Console;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Config;

final class InstallCommand extends Command
{
    protected $signature = 'pagerlite:install';

    protected $description = 'Install the PagerLite configuration, assets and database tables';

    public function handle(): int
    {
        $this->callSilently('vendor:publish', ['--tag' => 'pagerlite-config']);
        $this->components->info('Configuration published to [config/pagerlite.php].');

        $this->callSilently('vendor:publish', ['--tag' => 'pagerlite-assets', '--force' => true]);
        $this->components->info('Dashboard assets published to [public/vendor/pagerlite].');

        if ($this->confirm('Run the database migrations now?', true)) {
            $this->call('migrate');
        }

        $this->components->info('PagerLite is installed. Next steps:');
        $this->components->bulletList([
            'Set PAGERLITE_TOKEN in your .env so monitoring tools can report events.',
            'Run a queue worker (php artisan queue:work) — escalation relies on delayed jobs.',
            'Authorize dashboard access with PagerLite::auth() — by default only the local environment may view it.',
            sprintf('Visit /%s to add members and put someone on call.', Config::string('pagerlite.path')),
        ]);

        return self::SUCCESS;
    }
}
