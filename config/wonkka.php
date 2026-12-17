<?php

return [
    // A key from Settings → API: `wk_live_...`, or `wk_test_...` for the sandbox.
    'api_key' => env('WONKKA_API_KEY'),

    // The signing secret of your webhook, shown once when you add it.
    'webhook_secret' => env('WONKKA_WEBHOOK_SECRET'),

    'base_url' => env('WONKKA_BASE_URL', 'https://api.wonkka.app/v1'),

    // Seconds to wait for each answer.
    'timeout' => env('WONKKA_TIMEOUT', 30.0),

    // How many times a request that failed on the way or on Wonkka's side
    // is sent again. 0 never retries.
    'max_retries' => env('WONKKA_MAX_RETRIES', 2),
];
