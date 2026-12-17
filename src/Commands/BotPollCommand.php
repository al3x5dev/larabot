<?php

namespace Mk4U\LaraBot\Commands;

use Mk4U\TGram\Bot;
use Mk4U\TGram\Core\Entities\Update;
use Mk4U\TGram\Exceptions\BotException;
use Illuminate\Console\Command;

class BotPollCommand extends Command
{
    protected $signature = 'tgram:poll {interval=3}';
    protected $description = 'Starts the bot using long polling instead of a webhook';

    private bool $running = true;

    public function handle(): int
    {
        $interval = $this->argument('interval');

        if (!is_numeric($interval) || (int)$interval < 0 || (int)$interval != (float)$interval) {
            $this->error('The interval must be a positive integer (seconds).');
            return 1;
        }
        $interval = (int)$interval;

        $this->handleSignals();

        $bot = app('tgram');
        $offset = 0;

        // Telegram no entrega updates por webhook y polling a la vez (409): elimina el webhook activo
        $this->deleteWebhook($bot);

        $this->info(sprintf(
            'Polling started (interval: %ds). Press Ctrl+C to stop.',
            $interval
        ));

        while ($this->running) {
            try {
                $updates = $bot->getUpdates($offset, timeout: $interval);
            } catch (\Throwable $th) {
                // 409 = el webhook sigue vivo: reintenta borrarlo con red restablecida
                if (str_contains($th->getMessage(), '409') || stripos($th->getMessage(), 'conflict') !== false) {
                    $this->deleteWebhook($bot);
                }

                $wait = ($th instanceof BotException && $th->retryAfter > 0)
                    ? $th->retryAfter
                    : max(1, $interval);

                $this->error(sprintf(
                    'WARNING: API error: %s — retrying in %ds...',
                    $th->getMessage(),
                    $wait
                ));
                sleep($wait);
                continue;
            }

            foreach ($updates as $raw) {
                $id = $raw['update_id'] ?? '?';
                $type = null;

                try {
                    $update = new Update($raw);
                    $type = $update->type();
                    $bot->run($update);

                    $this->info(sprintf(
                        'update_id: %s, type: %s',
                        $id,
                        $type ?? 'unknown'
                    ));

                    $offset = (is_int($id) ? $id : (int)$id) + 1;
                } catch (\Throwable $th) {
                    $this->error(sprintf(
                        'ERROR: update_id: %s, type: %s — %s',
                        $id,
                        $type ?? 'unknown',
                        $th->getMessage()
                    ));
                }
            }

            if ($interval === 0 && empty($updates)) {
                sleep(1);
            }
        }

        $this->info('Polling stopped.');

        return 0;
    }

    /**
     * Intenta borrar el webhook sin dejar que un fallo de red detenga el polling
     */
    private function deleteWebhook(Bot $bot): void
    {
        try {
            $bot->deleteWebhook(drop_pending_updates: true);
        } catch (\Throwable $e) {
            $this->error('WARNING: webhook could not be deleted: ' . $e->getMessage() . ' — polling will continue');
        }
    }

    private function handleSignals(): void
    {
        if (!function_exists('pcntl_async_signals')) {
            return;
        }

        pcntl_async_signals(true);

        $stop = function () {
            $this->running = false;
        };

        pcntl_signal(SIGINT, $stop);
        pcntl_signal(SIGTERM, $stop);
    }
}
