<?php

declare(strict_types=1);

/*
 * ValidatesHost.php
 * Copyright (c) 2026 james@firefly-iii.org
 *
 * This file is part of Firefly III (https://github.com/firefly-iii).
 *
 * This program is free software: you can redistribute it and/or modify
 * it under the terms of the GNU Affero General Public License as
 * published by the Free Software Foundation, either version 3 of the
 * License, or (at your option) any later version.
 *
 * This program is distributed in the hope that it will be useful,
 * but WITHOUT ANY WARRANTY; without even the implied warranty of
 * MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
 * GNU Affero General Public License for more details.
 *
 * You should have received a copy of the GNU Affero General Public License
 * along with this program.  If not, see <https://www.gnu.org/licenses/>.
 */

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

            throw new FireflyException(
                'The Host-header does not match the host in the APP_URL environment variable. Please make sure these match. See also: https://bit.ly/FF3-host-header'
            );
        }
        if (null === $url) {
            $url = route('password.reset', ['test']);
        }

        try {
            /** @var mixed $parts */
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

            throw new FireflyException(
                'The Host-header does not match the host in the route. Please make sure these match. See also: https://bit.ly/FF3-host-header'
            );
        }
    }
}
