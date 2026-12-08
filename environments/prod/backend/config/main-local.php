<?php

require_once dirname(__DIR__, 2) . '/common/config/prod-url.php';
$baseUrl = resolveProdBaseUrl();

$documentRoot = $_SERVER['DOCUMENT_ROOT'] ?? '';
if ($documentRoot === '' && PHP_SAPI === 'cli') {
    $documentRoot = dirname(__DIR__, 3) . DIRECTORY_SEPARATOR . 'htdocs';
}
if ($documentRoot === '') {
    throw new RuntimeException('DOCUMENT_ROOT must be configured for production uploads.');
}

return [
    'aliases' => [
        '@frontendUrl' => $baseUrl,
        '@backendUrl' => $baseUrl . '/admin',
        '@equipmentUploadsPath' => rtrim($documentRoot, '/\\')
            . DIRECTORY_SEPARATOR . 'uploads'
            . DIRECTORY_SEPARATOR . 'equipos',
    ],
    'components' => [
        'request' => [
            // !!! insert a secret key in the following (if it is empty) - this is required by cookie validation
            'cookieValidationKey' => '',
        ],
    ],
];
