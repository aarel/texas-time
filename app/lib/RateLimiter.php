<?php

declare(strict_types=1);

/**
 * Naive file-based rate limiter for lightweight POST endpoints.
 */
class RateLimiter
{
    public static function hit(string $key, int $maxAttempts, int $decaySeconds): bool
    {
        $path = __DIR__ . '/../../storage/ratelimit.json';
        if (! file_exists($path)) {
            file_put_contents($path, '{}');
        }

        $store = json_decode(file_get_contents($path), true) ?: [];
        $now = time();
        $windowStart = $now - $decaySeconds;

        $entries = $store[$key] ?? [];
        $entries = array_filter($entries, fn ($timestamp) => $timestamp >= $windowStart);
        $entries[] = $now;
        $store[$key] = $entries;
        file_put_contents($path, json_encode($store));

        return count($entries) <= $maxAttempts;
    }
}
