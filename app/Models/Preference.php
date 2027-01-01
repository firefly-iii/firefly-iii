<?php

/**
 * Preference.php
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

namespace FireflyIII\Models;

use FireflyIII\Support\Models\ReturnsIntegerIdTrait;
use FireflyIII\Support\Models\ReturnsIntegerUserIdTrait;
use FireflyIII\User;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;
use Override;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

use function Safe\preg_replace;

/**
 * @property mixed       $data
 * @property int         $id
 * @property null|Carbon $created_at
 * @property null|Carbon $updated_at
 * @property int         $user_id
 * @property null|int    $user_group_id
 * @property string      $name
 * @property User        $user
 *
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Preference newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Preference newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Preference query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Preference whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Preference whereData($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Preference whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Preference whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Preference whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Preference whereUserGroupId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Preference whereUserId($value)
 */
final class Preference extends Model
{
    use ReturnsIntegerIdTrait;
    use ReturnsIntegerUserIdTrait;

    #[Override]
    protected $fillable = ['user_id', 'data', 'name', 'user_group_id'];

    public static function normalizeName(string $name): string
    {
        // remove non-asci characters, lowercase, trim.
        $name = preg_replace('/[^A-Za-z0-9_\-\.]/', '', $name);

        return strtolower(trim($name));
    }

    /**
     * Route binder. Converts the key in the URL to the specified object (or throw 404).
     *
     * @throws NotFoundHttpException
     */
    public static function routeBinder(self|string $value): self
    {
        if ($value instanceof self) {
            $value = (int) $value->id;
        }
        if (auth()->check()) {
            /** @var User $user */
            $user        = auth()->user();

            // some preferences do not have an administration ID.
            // some need it, to make sure the correct one is selected.
            $userGroupId = clamp((int) $user->user_group_id, 0, 2_147_483_646);
            $userGroupId = 0 === $userGroupId ? null : $userGroupId;

            /** @var null|Preference $preference */
            $preference  = null;
            $items       = config('firefly.user_group_specific_prefs');
            $value       = self::normalizeName($value);

            if (null !== $userGroupId && in_array($value, $items, true)) {
                // find a preference with a specific user_group_id
                $preference = $user->preferences()->where('user_group_id', $userGroupId)->where('name', $value)->first();
            }
            if (!in_array($value, $items, true)) {
                // find any one.
                $preference = $user->preferences()->where('name', $value)->first();
            }

            // try again with ID, but this time don't care about the preferred user_group_id
            if (null === $preference) {
                $preference = $user
                    ->preferences()
                    ->where('id', clamp((int) $value, 0, 2_147_483_646))
                    ->first()
                ;
            }
            if (null !== $preference) {
                /** @var Preference $preference */
                return $preference;
            }
            $default     = config('firefly.default_preferences');
            if (array_key_exists($value, $default)) {
                $preference                = new self();
                $preference->name          = $value;
                $preference->data          = $default[$value];
                $preference->user_id       = (int) $user->id;
                $preference->user_group_id = in_array($value, $items, true) ? $userGroupId : null;
                $preference->save();

                return $preference;
            }

            throw new NotFoundHttpException();
        }

        throw new AuthenticationException();
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    #[Override]
    protected function casts(): array
    {
        return [
            'created_at'    => 'datetime',
            'updated_at'    => 'datetime',
            'data'          => 'array',
            'user_id'       => 'integer',
            'user_group_id' => 'integer',
        ];
    }
}
