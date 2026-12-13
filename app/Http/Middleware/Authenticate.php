<?php

/**
 * Authenticate.php
 * Copyright (c) 2019 james@firefly-iii.org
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

declare(strict_types=1);

namespace FireflyIII\Http\Middleware;

use Closure;
use FireflyIII\Exceptions\FireflyException;
use FireflyIII\User;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Contracts\Auth\Factory as Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

/**
 * Class Authenticate
 */
final class Authenticate
{
    /**
     * Create a new middleware instance.
     */
    public function __construct(
        /**
         * The authentication factory instance.
         */
        private Auth $auth,
    ) {}

    /**
     * Handle an incoming request.
     *
     * @param Request  $request
     * @param string[] ...$guards
     *
     * @return mixed
     *
     * @throws FireflyException
     * @throws AuthenticationException
     */
    public function handle($request, Closure $next, ...$guards)
    {
        $this->authenticate($request, $guards);

        return $next($request);
    }

    /**
     * Determine if the user is logged in to any of the given guards.
     *
     * @param mixed $request
     *
     * @return mixed
     *
     * @throws FireflyException
     * @throws AuthenticationException
     *
     * @SuppressWarnings("PHPMD.UnusedFormalParameter")
     */
    private function authenticate($request, array $guards)
    {
        if (0 === count($guards)) {
            // Log::debug('in Authenticate::authenticate() with zero guards.');
            // There are no guards defined, go for the default guard:
            if (auth()->check()) {
                // Log::debug('User is authenticated.');
                $user = auth()->user();
                $this->validateBlockedUser($user, $guards);

                return;
            }
            // @noinspection PhpUndefinedMethodInspection
            $this->auth->authenticate();
            if (!$this->auth->check()) {
                Log::warning(sprintf('Could not authenticate user with guard "%s"', get_class($this->auth)));

                throw new AuthenticationException('The user is not logged in but must be.', $guards);
            }
        }

        throw new FireflyException('This point is generally unreachable.');
    }

    /**
     * @throws AuthenticationException
     */
    private function validateBlockedUser(?User $user, array $guards): void
    {
        if (!$user instanceof User) {
            Log::warning('User is null, throw exception?');
        }
        // \Illuminate\Support\Facades\Log::debug(get_class($user));
        if ($user instanceof User && 1 === (int) $user->blocked) {
            $message = (string) trans('firefly.block_account_logout');
            if ('email_changed' === $user->blocked_code) {
                $message = (string) trans('firefly.email_changed_logout');
            }
            Log::warning('User is blocked, cannot use authentication method.');
            app('session')->flash('logoutMessage', $message);
            // @noinspection PhpUndefinedMethodInspection
            $this->auth->logout();

            throw new AuthenticationException('Blocked account.', $guards);
        }

        // Log::debug(sprintf('User #%d is not blocked.', $user->id));
    }
}
