<?php

use Andre\ReadTime\Api\DiscussionReadTimeFields;
use Andre\ReadTime\Console\RecalculateCommand;
use Andre\ReadTime\Listener\UpdateWordCount;
use Flarum\Api\Resource\DiscussionResource;
use Flarum\Discussion\Discussion;
use Flarum\Extend;
use Flarum\Post\Event\Deleted;
use Flarum\Post\Event\Hidden;
use Flarum\Post\Event\Posted;
use Flarum\Post\Event\Restored;
use Flarum\Post\Event\Revised;

return [
    (new Extend\Frontend('forum'))
        ->js(__DIR__.'/js/dist/forum.js')
        ->css(__DIR__.'/less/forum.less'),

    (new Extend\Frontend('admin'))
        ->js(__DIR__.'/js/dist/admin.js'),

    new Extend\Locales(__DIR__.'/locale'),

    (new Extend\Model(Discussion::class))
        ->cast('word_count', 'integer')
        ->default('word_count', 0),

    (new Extend\ApiResource(DiscussionResource::class))
        ->fields(DiscussionReadTimeFields::class),

    (new Extend\Settings())
        ->default('andrexdd-read-time.words_per_minute', 200)
        ->default('andrexdd-read-time.minimum_word_count', 0),

    (new Extend\Event())
        ->listen(Posted::class, [UpdateWordCount::class, 'handlePosted'])
        ->listen(Revised::class, [UpdateWordCount::class, 'handleRevised'])
        ->listen(Hidden::class, [UpdateWordCount::class, 'handleHidden'])
        ->listen(Restored::class, [UpdateWordCount::class, 'handleRestored'])
        ->listen(Deleted::class, [UpdateWordCount::class, 'handleDeleted']),

    (new Extend\Console())
        ->command(RecalculateCommand::class),
];
