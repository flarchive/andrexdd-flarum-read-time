<?php

namespace Andre\ReadTime;

use Flarum\Discussion\Discussion;
use Flarum\Post\CommentPost;

/**
 * Recomputes and persists the total word count of a discussion from its
 * currently visible comment posts.
 *
 * The whole thread is re-summed rather than kept as a running delta: a
 * running total would drift the moment a post is edited, hidden, restored,
 * merged, or imported out of order, and there is no reliable way to catch
 * every such case. Re-summing is always correct and costs one query.
 */
final class DiscussionWordCounter
{
    public function recalculate(int $discussionId): void
    {
        $discussion = Discussion::query()->find($discussionId);

        if ($discussion === null) {
            return;
        }

        $wordCount = CommentPost::query()
            ->where('discussion_id', $discussionId)
            ->whereNull('hidden_at')
            ->pluck('content')
            ->sum(static fn (?string $content) => WordCounter::count($content));

        if ((int) $discussion->word_count !== $wordCount) {
            $discussion->word_count = $wordCount;
            $discussion->save();
        }
    }
}
