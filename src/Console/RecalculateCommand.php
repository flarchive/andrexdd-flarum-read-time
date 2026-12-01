<?php

namespace Andre\ReadTime\Console;

use Andre\ReadTime\DiscussionWordCounter;
use Flarum\Discussion\Discussion;
use Illuminate\Console\Command;
use Illuminate\Support\Collection;

/**
 * Backfills word_count for discussions that existed before this extension
 * was installed. New discussions and edits are kept up to date automatically
 * by the event listener, so this only needs to run once after installing.
 */
class RecalculateCommand extends Command
{
    protected const CHUNK_SIZE = 200;

    protected $signature = 'read-time:recalculate';

    protected $description = 'Recalculate the word count and estimated reading time of every discussion';

    public function handle(DiscussionWordCounter $counter): int
    {
        $total = Discussion::query()->count();

        if ($total === 0) {
            $this->info('No discussions found. Nothing to do.');

            return self::SUCCESS;
        }

        $progress = $this->output->createProgressBar($total);
        $progress->start();

        Discussion::query()
            ->select(['id'])
            ->orderBy('id')
            ->chunkById(self::CHUNK_SIZE, function (Collection $discussions) use ($counter, $progress) {
                foreach ($discussions as $discussion) {
                    $counter->recalculate($discussion->id);
                    $progress->advance();
                }
            });

        $progress->finish();
        $this->newLine();
        $this->info("Recalculated $total discussions.");

        return self::SUCCESS;
    }
}
