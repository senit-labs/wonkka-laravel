<?php

declare(strict_types=1);

namespace Wonkka\Laravel;

use Illuminate\Contracts\Foundation\CachesConfiguration;
use Illuminate\Support\ServiceProvider;
use Wonkka\Wonkka;

class WonkkaServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfig();
        // One client for the request: it only holds its configuration.
        $this->app->singleton(Wonkka::class, static function ($app): Wonkka {
            $config = $app->make('config')->get('wonkka');
            if (empty($config['api_key'])) {
                throw new \RuntimeException('Set WONKKA_API_KEY to use the Wonkka API.');
            }
            return new Wonkka(
                $config['api_key'],
                $config['base_url'] ?? 'https://api.wonkka.app/v1',
                (float) ($config['timeout'] ?? 30.0),
                (int) ($config['max_retries'] ?? 2),
            );
        });
        $this->app->alias(Wonkka::class, 'wonkka');
    }

    public function boot(): void
    {
        if ($this->app->runningInConsole()) {
            $this->publishes(
                [__DIR__ . '/../config/wonkka.php' => $this->app->configPath('wonkka.php')],
                'wonkka-config',
            );
        }
    }

    /** The package's defaults under whatever the application sets. */
    private function mergeConfig(): void
    {
        if ($this->app instanceof CachesConfiguration && $this->app->configurationIsCached()) {
            return;
        }
        $config = $this->app->make('config');
        $config->set('wonkka', array_merge(
            require __DIR__ . '/../config/wonkka.php',
            $config->get('wonkka', []),
        ));
    }
}
