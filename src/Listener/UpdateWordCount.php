<?php

namespace Andre\ReadTime\Listener;

use Andre\ReadTime\DiscussionWordCounter;
use Flarum\Post\Event\Deleted;
use Flarum\Post\Event\Hidden;
use Flarum\Post\Event\Posted;
use Flarum\Post\Event\Restored;
use Flarum\Post\Event\Revised;

class UpdateWordCount
{
    public function __construct(
        private readonly DiscussionWordCounter $counter
    ) {
    }

    public function handlePosted(Posted $event): void
    {
        $this->counter->recalculate($event->post->discussion_id);
    }

    public function handleRevised(Revised $event): void
    {
        $this->counter->recalculate($event->post->discussion_id);
    }

    public function handleHidden(Hidden $event): void
    {
        $this->counter->recalculate($event->post->discussion_id);
    }

    public function handleRestored(Restored $event): void
    {
        $this->counter->recalculate($event->post->discussion_id);
    }

    public function handleDeleted(Deleted $event): void
    {
        $this->counter->recalculate($event->post->discussion_id);
    }
}
