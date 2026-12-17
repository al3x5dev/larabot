<?php

return [
    'token' => env('BOT_TOKEN', ''),
    'secret' => env('BOT_SECRET', null),
    'admins' => array_map('intval', array_filter(array_map('trim', explode(',', env('BOT_MANAGERS', ''))))),
    'debug' => env('BOT_DEBUG', env('APP_DEBUG', false)),
    'abs_path' => base_path(),
];
