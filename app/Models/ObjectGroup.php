<?php

/**
 * ObjectGroup.php
 * Copyright (c) 2020 james@firefly-iii.org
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
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphToMany;
use Illuminate\Support\Carbon;
use Override;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

/**
 * @property int                        $id
 * @property int                        $user_id
 * @property int                        $user_group_id
 * @property null|Carbon                $created_at
 * @property null|Carbon                $updated_at
 * @property null|Carbon                $deleted_at
 * @property string                     $title
 * @property int                        $order
 * @property Collection<int, Account>   $accounts
 * @property null|int                   $accounts_count
 * @property Collection<int, Bill>      $bills
 * @property null|int                   $bills_count
 * @property Collection<int, Category>  $categories
 * @property null|int                   $categories_count
 * @property Collection<int, PiggyBank> $piggyBanks
 * @property null|int                   $piggy_banks_count
 * @property User                       $user
 *
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ObjectGroup newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ObjectGroup newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ObjectGroup query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ObjectGroup whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ObjectGroup whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ObjectGroup whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ObjectGroup whereOrder($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ObjectGroup whereTitle($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ObjectGroup whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ObjectGroup whereUserGroupId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ObjectGroup whereUserId($value)
 */
final class ObjectGroup extends Model
{
    use ReturnsIntegerIdTrait;
    use ReturnsIntegerUserIdTrait;

    #[Override]
    protected $fillable = ['title', 'order', 'user_id', 'user_group_id'];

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
            $objectGroupId = clamp((int) $value, 0, 2_147_483_646);

            /** @var null|ObjectGroup $objectGroup */
            $objectGroup   = self::where('object_groups.id', $objectGroupId)->where('object_groups.user_id', auth()->user()->id)->first();
            if (null !== $objectGroup) {
                return $objectGroup;
            }

            throw new NotFoundHttpException();
        }

        throw new AuthenticationException();
    }

    /**
     * @return MorphToMany
     */
    public function accounts(): MorphToMany
    {
        return $this->morphedByMany(Account::class, 'object_groupable');
    }

    /**
     * @return MorphToMany
     */
    public function bills(): MorphToMany
    {
        return $this->morphedByMany(Bill::class, 'object_groupable');
    }

    /**
     * @return MorphToMany
     */
    public function categories(): MorphToMany
    {
        return $this->morphedByMany(Category::class, 'object_groupable');
    }

    public function order(): Attribute
    {
        return Attribute::make(get: static fn ($value): int => (int) $value);
    }

    /**
     * @return MorphToMany
     */
    public function piggyBanks(): MorphToMany
    {
        return $this->morphedByMany(PiggyBank::class, 'object_groupable');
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
            'user_id'       => 'integer',
            'user_group_id' => 'integer',
            'deleted_at'    => 'datetime',
        ];
    }
}
