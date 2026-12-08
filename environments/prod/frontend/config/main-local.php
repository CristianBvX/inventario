<?php

require_once dirname(__DIR__, 2) . '/common/config/prod-url.php';
$baseUrl = resolveProdBaseUrl();

return [
    'aliases' => [
        '@frontendUrl' => $baseUrl,
        '@backendUrl' => $baseUrl . '/admin',
    ],
    'components' => [
        'request' => [
            // !!! insert a secret key in the following (if it is empty) - this is required by cookie validation
            'cookieValidationKey' => '',
        ],
    ],
];
