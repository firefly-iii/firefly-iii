<?php

declare(strict_types=1);

/*
 * ChecksForUpdates.php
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

namespace FireflyIII\Console\Commands\System;

use FireflyIII\Helpers\Update\UpdateTrait;
use FireflyIII\Support\Facades\AppConfiguration;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Signature('firefly-iii:check-for-updates {--F|force : Force the update check.}')]
#[Description('Checks if a new version is available.')]
class ChecksForUpdates extends Command
{
    use UpdateTrait;

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $force      = (bool) $this->option('force');
        $permission = AppConfiguration::get('permission_update_check', -1)->data;
        $channel    = AppConfiguration::get('update_channel', 'stable')->data;
        if (-1 === $permission && !$force) {
            $this->warn('Update check permission is set to "ask me later". You must force it using --F or --force.');

            return Command::FAILURE;
        }
        if (-1 === $permission) {
            $this->warn('Update check permission is set to "ask me later", and you have forced the update check to continue.');
        }
        if (0 === $permission) {
            $this->error('Update check permission is set to "never". You must change this in your settings first.');

            return Command::FAILURE;
        }
        $this->info(sprintf('The update channel to use is "%s".', $channel));

        $release    = $this->getLatestRelease();
        $level      = 'info';
        $message    = trans('firefly.no_new_release_available');
        if ('' !== $release->getError()) {
            $level   = 'error';
            $message = $release->getError();
        }
        if ($release->isNewVersionAvailable()) {
            // if running develop, slightly different message.
            if (str_contains(config('firefly.version'), 'develop')) {
                $message = trans('firefly.update_current_dev_older', ['version' => config('firefly.version'), 'new_version' => $release->getNewVersion()]);
            }
            if (!str_contains(config('firefly.version'), 'develop')) {
                $message = trans('firefly.update_new_version_alert', [
                    'your_version' => config('firefly.version'),
                    'new_version'  => $release->getNewVersion(),
                    'date'         => $release->getPublishedAt()->format('Y-m-d H:i:s'),
                ]);
            }
        }
        if ('info' === $level) {
            $this->info($message);

            return Command::SUCCESS;
        }
        $this->error($message);

        return Command::FAILURE;
    }
}
