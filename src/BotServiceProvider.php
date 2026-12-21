<?php

namespace Mk4U\LaraBot;

use Illuminate\Support\ServiceProvider;
use Illuminate\Console\Command;

class BotServiceProvider extends ServiceProvider
{
    public function boot()
    {
        // Publicar configuraci��n
        $this->publishes([
            __DIR__ . '/../config/bot.php' => config_path('bot.php'),
        ], 'bot-config');

        // Registrar comandos de Artisan
        $this->commands([
            BotCommand::class,
            BotHookAboutCommand::class,
            BotHookDeleteCommand::class,
            BotHookInfoCommand::class,
            BotHookSetCommand::class,
            BotRegisterCommand::class,
            BotTelegramCallbacksCommand::class,
            BotTelegramConversationsCommand::class,
            BotTelegramHandlerCommand::class,
            BotTelegramMiddlewareCommand::class,
            BotTelegramCommandsCommand::class,
            BotPollCommand::class
        ]);
    }

    public function register()
    {
        // Fusionar configuraci��n
        $this->mergeConfigFrom(__DIR__ . '/../config/bot.php', 'bot');

        $this->app->singleton(Bot::class, function ($app) {
            $config = config('bot');
            $config['cache'] = new LaravelPsr16Cache($app['cache']->store());
            return new Bot($config);
        });

        $this->app->alias(Bot::class, 'tgram');
    }
}