<?php

namespace Andre\ReadTime\Api;

use Andre\ReadTime\ReadTimeCalculator;
use Flarum\Api\Schema;
use Flarum\Discussion\Discussion;
use Flarum\Settings\SettingsRepositoryInterface;

class DiscussionReadTimeFields
{
    public function __construct(
        private readonly SettingsRepositoryInterface $settings
    ) {
    }

    public function __invoke(): array
    {
        return [
            Schema\Integer::make('wordCount')
                ->get(static fn (Discussion $discussion) => (int) $discussion->word_count),

            Schema\Integer::make('estimatedReadingTime')
                ->nullable()
                ->get(function (Discussion $discussion) {
                    $wordCount = (int) $discussion->word_count;
                    $minimum = (int) $this->settings->get('andrexdd-read-time.minimum_word_count');

                    if ($wordCount < $minimum) {
                        return null;
                    }

                    $wordsPerMinute = (int) $this->settings->get('andrexdd-read-time.words_per_minute');

                    return ReadTimeCalculator::minutes($wordCount, $wordsPerMinute);
                }),
        ];
    }
}
