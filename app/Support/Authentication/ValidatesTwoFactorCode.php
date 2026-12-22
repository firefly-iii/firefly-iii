<?php
/*
 * ValidatesTwoFactorCode.php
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

declare(strict_types=1);

namespace FireflyIII\Support\Authentication;

use Carbon\Carbon;
use FireflyIII\Events\Security\User\UserHasFewMFABackupCodesLeft;
use FireflyIII\Events\Security\User\UserHasNoMFABackupCodesLeft;
use FireflyIII\Support\Facades\Preferences;
use Illuminate\Support\Facades\Log;

trait ValidatesTwoFactorCode
{
    /**
     * Each MFA history has a timestamp and a code, saving the MFA entries for 5 minutes. So if the
     * submitted MFA code has been submitted in the last 5 minutes, it won't work despite being valid.
     */
    private function inMFAHistory(string $mfaCode, array $mfaHistory): bool
    {
        $now = Carbon::now()->getTimestamp();
        foreach ($mfaHistory as $entry) {
            $time = $entry['time'];
            $code = $entry['code'];
            if ($code === $mfaCode && ($now - $time) <= 300) {
                return true;
            }
        }

        return false;
    }

    /**
     * Remove old entries from the preferences array.
     */
    private function filterMFAHistory(): void
    {
        /** @var array $mfaHistory */
        $mfaHistory = Preferences::get('mfa_history', [], true)->data;
        $newHistory = [];
        $now        = Carbon::now()->getTimestamp();
        foreach ($mfaHistory as $entry) {
            $time = $entry['time'];
            $code = $entry['code'];
            if (($now - $time) <= 300) {
                $newHistory[] = ['time' => $time, 'code' => $code];
            }
        }
        Preferences::set('mfa_history', $newHistory, true);
    }

    private function addToMFAFailureCounter(): void
    {
        $preference = (int) Preferences::get('mfa_failure_count', 0, true)->data;
        ++$preference;
        Log::channel('audit')->info(sprintf('MFA failure count is set to %d.', $preference));
        Preferences::set('mfa_failure_count', $preference, true);
        $preference = clamp($preference, 2, 4);
        $count      = 2 ** $preference;
        Log::debug(sprintf('Sleeping for %d seconds to slow down brute force attacks.', $count));
        sleep($count);
    }

    private function resetMFAFailureCounter(): void
    {
        Preferences::set('mfa_failure_count', 0, true);
        Log::channel('audit')->info('MFA failure count is set to zero.');
    }

    /**
     * Remove the used code from the list of backup codes.
     */
    private function removeFromBackupCodes(string $mfaCode): void
    {
        $list    = Preferences::get('mfa_recovery', [], true)->data;
        if (!is_array($list)) {
            $list = [];
        }
        $newList = array_values(array_diff($list, [$mfaCode]));

        // if the list is 3 or less, send a notification.
        if (count($newList) <= 3 && count($newList) > 0) {
            $user = auth()->user();
            Log::channel('audit')->info(sprintf('User "%s" has used a backup code. They have %d backup codes left.', $user->email, count($newList)));
            event(new UserHasFewMFABackupCodesLeft($user, count($newList)));
        }
        // if the list is empty, send notification
        if (0 === count($newList)) {
            $user = auth()->user();
            Log::channel('audit')->info(sprintf('User "%s" has used their last backup code.', $user->email));
            event(new UserHasNoMFABackupCodesLeft($user));
        }

        Preferences::set('mfa_recovery', $newList, true);
    }

    /**
     * Checks if code is in users backup codes.
     */
    private function isBackupCode(string $mfaCode): bool
    {
        $list = Preferences::get('mfa_recovery', [], true)->data;
        if (!is_array($list)) {
            $list = [];
        }

        return in_array($mfaCode, $list, true);
    }



    private function getMFAFailureCounter(): int
    {
        $value = (int) Preferences::get('mfa_failure_count', 0, true)->data;
        Log::channel('audit')->info(sprintf('MFA failure count is %d.', $value));

        return $value;
    }



    private function addToMFAHistory(string $mfaCode): void
    {
        /** @var array $mfaHistory */
        $mfaHistory   = Preferences::get('mfa_history', [], true)->data;
        $entry        = ['time' => Carbon::now()->getTimestamp(), 'code' => $mfaCode];
        $mfaHistory[] = $entry;

        Preferences::set('mfa_history', $mfaHistory, true);
        $this->filterMFAHistory();
    }
}
