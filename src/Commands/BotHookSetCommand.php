<?php

namespace Mk4U\LaraBot\Commands;

use Illuminate\Console\Command;
use Mk4U\TGram\Config;

class BotHookSetCommand extends Command
{
    protected $signature = 'tgram:hook:set {url?}';
    protected $description = 'Set up the webhook for the Telegram bot from Laravel';

    use ValidatesBotToken;

    public function handle(): int
    {
        $url = $this->argument('url');

        if (empty($url)) {
            $url = $this->ask('What is the URL for sending updates?');
        }

        if (!filter_var($url, FILTER_VALIDATE_URL) || parse_url($url, PHP_URL_SCHEME) !== 'https') {
            $this->error('The URL must be a valid HTTPS URL.');
            return 1;
        }

        if ($this->ensureBotToken() !== null) {
            return 1;
        }

        try {
            $bot = app('tgram');
            $result = $bot->setWebhook($url, drop_pending_updates: true, secret_token: Config::secretToken());

            if ($result !== true) {
                $this->error('Failed to set webhook.');
                return 1;
            }

            $this->info('Webhook was set');
            return 0;
        } catch (\Exception $e) {
            $this->error('❌ Error: ' . $e->getMessage());
            return 1;
        }
    }
}
