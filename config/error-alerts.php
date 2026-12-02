<?php

return [
    'enabled' => env('ERROR_ALERTS_ENABLED', false),
    'to' => env('ERROR_ALERTS_TO', 'alan.nubicus@gmail.com'),
    'cache_store' => 'file',
    'deduplicate_for_seconds' => 300,
];
