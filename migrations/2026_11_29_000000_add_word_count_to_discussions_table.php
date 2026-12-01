<?php

use Flarum\Database\Migration;

return Migration::addColumns('discussions', [
    'word_count' => ['unsignedInteger', 'default' => 0],
]);
