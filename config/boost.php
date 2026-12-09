<?php

declare(strict_types=1);

return [

    'rules' => [
        'enabled' => env('BOOST_RULES_ENABLED', true),
        'scoped_guidelines' => env('BOOST_RULES_SCOPED_GUIDELINES', true),
    ],

    'guidelines' => [
        'exclude' => [
            'deployments',
            'inertia-laravel/core',
            'thesoftpulze/laravibe-standards/core',
        ],
    ],

];
