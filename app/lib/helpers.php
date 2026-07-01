<?php

if (!function_exists('kc_starts_with')) {
    function kc_starts_with(string $haystack, string $needle): bool
    {
        return $needle === '' || strpos($haystack, $needle) === 0;
    }
}

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

function app_path(string $path = ''): string
{
    return dirname(__DIR__) . ($path ? '/' . ltrim($path, '/') : '');
}

function public_path(string $path = ''): string
{
    return dirname(__DIR__, 2) . '/public' . ($path ? '/' . ltrim($path, '/') : '');
}

function url(string $path = ''): string
{
    $site = require app_path('config/site.php');
    $base = rtrim($site['base_url'] ?? '', '/');
    $path = '/' . ltrim($path, '/');

    if ($path === '/') {
        return $base ?: '/';
    }

    return $base . $path;
}

function is_active(string $currentPath, string $path): bool
{
    if ($path === '/') {
        return $currentPath === '/';
    }

    return kc_starts_with($currentPath, rtrim($path, '/'));
}

function page_meta(string $title, string $description): array
{
    return [
        'title' => $title,
        'description' => $description,
    ];
}
