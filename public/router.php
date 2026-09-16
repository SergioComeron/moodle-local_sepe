<?php

declare(strict_types=1);

$uri = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
if (is_string($uri) && $uri !== '/' && !str_contains($uri, "\0") && !str_contains($uri, '..')) {
    $docroot = realpath(__DIR__);
    $candidate = realpath(__DIR__ . $uri);
    if (
        $docroot !== false
        && $candidate !== false
        && str_starts_with($candidate, $docroot . DIRECTORY_SEPARATOR)
        && is_file($candidate)
    ) {
        return false;
    }
}

require __DIR__ . '/index.php';
