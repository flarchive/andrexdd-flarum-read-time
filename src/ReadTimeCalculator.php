<?php

namespace Andre\ReadTime;

/**
 * Turns a word count into a whole number of minutes, rounded up so that
 * anything under a minute still reads as "1 min" rather than "0 min".
 */
final class ReadTimeCalculator
{
    public static function minutes(int $wordCount, int $wordsPerMinute): int
    {
        if ($wordCount <= 0) {
            return 0;
        }

        $wordsPerMinute = max(1, $wordsPerMinute);

        return max(1, (int) ceil($wordCount / $wordsPerMinute));
    }
}
