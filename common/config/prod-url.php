<?php

if (!function_exists('resolveProdBaseUrl')) {
    /**
     * Resolves the public origin URL for production environments (Railway, custom domain, or fallback).
     */
    function resolveProdBaseUrl(string $fallback = 'https://inventario-demo.infinityfreeapp.com'): string
    {
        $appUrl = getenv('APP_URL');
        if (is_string($appUrl) && trim($appUrl) !== '') {
            return rtrim(trim($appUrl), '/');
        }

        $railwayDomain = getenv('RAILWAY_PUBLIC_DOMAIN');
        if (is_string($railwayDomain) && trim($railwayDomain) !== '') {
            return 'https://' . rtrim(trim($railwayDomain), '/');
        }

        $httpHost = $_SERVER['HTTP_HOST'] ?? '';
        if ($httpHost !== '') {
            $isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
                || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');
            $scheme = $isHttps ? 'https' : 'http';
            return $scheme . '://' . $httpHost;
        }

        return $fallback;
    }
}
