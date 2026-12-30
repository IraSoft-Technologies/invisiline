<?php
declare(strict_types=1);

/**
 * Registry helper for converted static HTML pages hosted cleanly through index.php.
 */
function nivas_converted_pages_manifest(): array
{
    static $cache = null;
    if (is_array($cache)) {
        return $cache;
    }

    $manifestPath = ROOT_DIR . '/config/converted_pages.json';
    if (!is_file($manifestPath)) {
        $cache = [];
        return $cache;
    }

    $raw = file_get_contents($manifestPath);
    $decoded = is_string($raw) ? json_decode($raw, true) : null;
    $cache = is_array($decoded) ? $decoded : [];
    return $cache;
}

function nivas_get_converted_page(string $route): ?array
{
    $manifest = nivas_converted_pages_manifest();
    return $manifest[$route] ?? null;
}

function nivas_all_converted_routes(): array
{
    return array_keys(nivas_converted_pages_manifest());
}
