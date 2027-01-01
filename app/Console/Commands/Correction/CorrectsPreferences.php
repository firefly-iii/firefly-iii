<?php

/*
 * CorrectsPreferences.php
 * Copyright (c) 2025 james@firefly-iii.org.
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
 * along with this program.  If not, see https://www.gnu.org/licenses/.
 */

declare(strict_types=1);

namespace FireflyIII\Console\Commands\Correction;

use FireflyIII\Models\Preference;
use FireflyIII\User;
use Illuminate\Console\Command;
use Override;
use Symfony\Component\Console\Command\Command as CommandAlias;

final class CorrectsPreferences extends Command
{
    #[Override]
    protected $description = 'Give Firefly III preferences a user group ID so they can be made administration specific.';

    #[Override]
    protected $signature = 'correction:preferences';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $this->movePreferencesToUserGroup();
        $this->renamePreferences();
        return CommandAlias::SUCCESS;
    }

    private function movePreferencesToUserGroup(): void
    {
        $items = config('firefly.user_group_specific_prefs'); // this array is currently empty.
        $users = User::get();

        /** @var User $user */
        foreach ($users as $user) {
            $count = 0;
            foreach ($items as $item) {
                $item       = Preference::normalizeName($item);
                $preference = Preference::query()->where('name', $item)->where('user_id', $user->id)->first();
                if (null === $preference) {
                    continue;
                }
                if (null === $preference->user_group_id) {
                    $preference->user_group_id = $user->user_group_id;
                    $preference->save();
                    ++$count;
                }
            }
            if ($count > 0) {
                $this->info(sprintf('Migrated %d preference(s) for user #%d ("%s").', $count, $user->id, $user->email));
            }
        }

    }

    private function newPreferenceExists(Preference $preference, string $name): bool
    {
        $set = Preference::query()
                         ->where('name', $name)
                         ->where('user_id', $preference->user_id)->get();
        /** @var Preference $preference */
        foreach ($set as $preference) {
            if ($preference->name === $name) {
                return true;
            }
        }
        return false;
    }

    private function renamePreferences(): void
    {
        $names       = config('firefly.renamed_preferences');
        $preferences = Preference::query()->whereIn('name', array_keys($names))->get();

        /** @var Preference $preference */
        foreach ($preferences as $preference) {
            /**
             * @var string $oldName
             * @var string $newName
             */
            foreach ($names as $oldName => $newName) {
                if ($preference->name === $oldName) {
                    if (!$this->newPreferenceExists($preference, $newName)) {
                        $preference->name = $newName;
                        $preference->save();
                        $this->info(sprintf('Renamed preference "%s" to "%s" for user #%d ("%s").', $oldName, $newName, $preference->user_id, $preference->user->email));
                        continue;
                    }
                    $preference->forceDelete();
                }
            }
        }
    }
}
