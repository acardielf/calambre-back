<?php

return [

    'rate_limiter' => [
        'block' => env('EDIS_RATE_LIMITER_BLOCK', 0),
        'allow' => env('EDIS_RATE_LIMITER_ALLOW', 1),
        'every' => env('EDIS_RATE_LIMITER_EVERY', 30),
    ],

];
