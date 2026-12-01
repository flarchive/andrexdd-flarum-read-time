<?php

use Flarum\Database\Migration;

return Migration::addColumns('discussions', [
    'word_count' => ['integer', 'unsigned' => true, 'default' => 0],
]);
