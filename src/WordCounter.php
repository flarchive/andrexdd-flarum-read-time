<?php

namespace Andre\ReadTime;

/**
 * Turns a post's raw stored content (s9e-formatted XML) into a word count.
 *
 * Kept free of Flarum/Eloquent dependencies so it can be tested in
 * isolation and reused anywhere a plain content string is available.
 */
final class WordCounter
{
    public static function count(?string $content): int
    {
        if ($content === null || trim($content) === '') {
            return 0;
        }

        $plain = preg_replace('/<[^>]+>/u', ' ', $content);

        if ($plain === null) {
            $plain = strip_tags($content);
        }

        $plain = html_entity_decode($plain, ENT_QUOTES | ENT_HTML5, 'UTF-8');

        $collapsed = preg_replace('/\s+/u', ' ', $plain);
        $plain = trim($collapsed === null ? $plain : $collapsed);

        if ($plain === '') {
            return 0;
        }

        $words = preg_split('/\s+/u', $plain, -1, PREG_SPLIT_NO_EMPTY);

        return $words === false ? 0 : count($words);
    }
}
