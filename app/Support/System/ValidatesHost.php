<?php

namespace FireflyIII\Support\System;

use FireflyIII\Exceptions\FireflyException;
use Illuminate\Support\Facades\Log;
use Safe\Exceptions\UrlException;
use function Safe\parse_url;

trait ValidatesHost
{
    /**
     * @throws FireflyException
     */
    protected function validateHost(?string $url = null): void
    {
        try {
            $configuredHost = parse_url((string) config('app.url'), PHP_URL_HOST);
        } catch (UrlException $e) {
            Log::error('There is no APP_URL set');

            throw new FireflyException('Please set a valid and correct Firefly III URL in the APP_URL environment variable.', 0, $e);
        }
        if (!is_string($configuredHost)) {
            Log::error('There is no valid APP_URL set');

            throw new FireflyException('Please set a valid and correct Firefly III URL in the APP_URL environment variable.');
        }
        $host = request()->host();
        if ($configuredHost !== $host) {
            Log::error(sprintf('Host header is "%s", APP_URL is "%s".', $host, $configuredHost));

            throw new FireflyException('The Host-header does not match the host in the APP_URL environment variable. Please make sure these match. See also: https://bit.ly/FF3-host-header');
        }
        if(null === $url) {
            $url = route('password.reset', ['test']);
        }

        try {
            $parts = parse_url($url);
        } catch (UrlException $e) {
            Log::error(sprintf('Could not parse URL "%s" into parts: %s', $url, $e->getMessage()));
            throw new FireflyException(sprintf('Could not parse URL "%s" into parts.', $url));
        }
        if (!is_array($parts) || !array_key_exists('host', $parts)) {
            Log::error(sprintf('Could not parse URL "%s" into parts.', $url));
            throw new FireflyException(sprintf('Could not parse URL "%s" into parts.', $url));
        }
        if ($parts['host'] !== $configuredHost) {
            Log::error(sprintf('Host header is "%s", route("index") points to "%s".', $host, $parts['host']));

            throw new FireflyException('The Host-header does not match the host in the route. Please make sure these match. See also: https://bit.ly/FF3-host-header');
        }
    }
}
