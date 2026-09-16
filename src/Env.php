<?php

declare(strict_types=1);

namespace Sepe;

final class Env
{
    /**
     * Carga pares KEY=VALUE desde un fichero .env sin sobreescribir el entorno real.
     *
     * @return array<string, string>
     */
    public static function loadFile(string $path): array
    {
        if (!is_file($path)) {
            return [];
        }

        $values = [];
        $lines = file($path, FILE_IGNORE_NEW_LINES);
        if ($lines === false) {
            return [];
        }

        foreach ($lines as $line) {
            $line = trim($line);
            if ($line === '' || str_starts_with($line, '#')) {
                continue;
            }
            if (!str_contains($line, '=')) {
                continue;
            }
            [$key, $value] = explode('=', $line, 2);
            $key = trim($key);
            $value = trim($value);
            if (
                (str_starts_with($value, '"') && str_ends_with($value, '"'))
                || (str_starts_with($value, "'") && str_ends_with($value, "'"))
            ) {
                $value = substr($value, 1, -1);
            }
            $values[$key] = $value;
        }

        return $values;
    }

    /**
     * @param array<string, string> $fileValues
     */
    public static function get(string $key, array $fileValues, ?string $default = null): ?string
    {
        $fromEnv = getenv($key);
        if ($fromEnv !== false && $fromEnv !== '') {
            return $fromEnv;
        }
        if (array_key_exists($key, $_ENV) && $_ENV[$key] !== '') {
            return (string) $_ENV[$key];
        }
        if (array_key_exists($key, $fileValues) && $fileValues[$key] !== '') {
            return $fileValues[$key];
        }

        return $default;
    }
}
