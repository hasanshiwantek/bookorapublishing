<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use MaxMind\Db\Reader;
use Throwable;

/**
 * IP geolocation from a local MMDB database file.
 *
 * Default data source: DB-IP "IP to City Lite" (free, CC BY 4.0, no account or
 * API key, commercial use allowed with attribution). A MaxMind GeoLite2-City.mmdb
 * file also works, because both use the same field layout.
 *
 * Lookups never leave the server, so there is no rate limit, no network latency
 * and no external outage that can delay or break a lead submission.
 */
class GeoLocationService
{
    public const NOT_AVAILABLE = 'Not Available';

    /**
     * @return array{city: string, region: string, country: string}
     */
    public function lookup(?string $ip): array
    {
        $empty = [
            'city' => self::NOT_AVAILABLE,
            'region' => self::NOT_AVAILABLE,
            'country' => self::NOT_AVAILABLE,
        ];

        // Localhost, private, reserved and malformed addresses: no lookup.
        if (! $ip || filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE) === false) {
            return $empty;
        }

        try {
            $cacheKey = 'geoip:'.$ip;

            if (is_array($cached = Cache::get($cacheKey))) {
                return $cached;
            }

            $result = $this->lookupInDatabase($ip);

            if ($result === null) {
                return $empty; // not cached, so it is retried once the database is available
            }

            Cache::put($cacheKey, $result, now()->addDays(7));

            return $result;
        } catch (Throwable $e) {
            Log::warning('Geolocation lookup failed', ['ip' => $ip, 'error' => $e->getMessage()]);

            return $empty;
        }
    }

    private function lookupInDatabase(string $ip): ?array
    {
        $path = config('services.geoip.database');

        if (! $path || ! is_file($path) || ! is_readable($path)) {
            Log::warning('Geolocation database not found; run "php artisan geoip:update"', ['path' => $path]);

            return null;
        }

        $reader = new Reader($path);

        try {
            $record = $reader->get($ip);
        } finally {
            $reader->close();
        }

        if (! is_array($record)) {
            return null; // IP not present in the database
        }

        return [
            'city' => $this->name($record['city'] ?? null),
            'region' => $this->name($record['subdivisions'][0] ?? null),
            'country' => $this->name($record['country'] ?? null),
        ];
    }

    private function name($node): string
    {
        $name = is_array($node) ? ($node['names']['en'] ?? null) : null;

        return is_string($name) && trim($name) !== '' ? trim($name) : self::NOT_AVAILABLE;
    }
}
