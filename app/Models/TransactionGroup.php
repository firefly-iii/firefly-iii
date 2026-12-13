<?php

/**
 * TransactionGroup.php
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

use FireflyIII\Handlers\Observer\DeletedTransactionGroupObserver;
use FireflyIII\Support\Models\ReturnsIntegerIdTrait;
use FireflyIII\Support\Models\ReturnsIntegerUserIdTrait;
use FireflyIII\User;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Log;
use Override;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

/**
 * @property User                           $user
 * @property UserGroup                      $userGroup
 * @property Collection<TransactionJournal> $transactionJournals
 * @property int                            $id
 * @property null|Carbon                    $created_at
 * @property null|Carbon                    $updated_at
 * @property null|Carbon                    $deleted_at
 * @property int                            $user_id
 * @property int                            $user_group_id
 * @property null|string                    $title
 * @property null|int                       $transaction_journals_count
 *
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionGroup newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionGroup newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionGroup onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionGroup query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionGroup whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionGroup whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionGroup whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionGroup whereTitle($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionGroup whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionGroup whereUserGroupId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionGroup whereUserId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionGroup withTrashed(bool $withTrashed = true)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionGroup withoutTrashed()
 */
#[ObservedBy([DeletedTransactionGroupObserver::class])]
final class TransactionGroup extends Model
{
    use ReturnsIntegerIdTrait;
    use ReturnsIntegerUserIdTrait;
    use SoftDeletes;

    #[Override]
    protected $fillable = ['user_id', 'user_group_id', 'title'];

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
        Log::debug(sprintf('Now in %s("%s")', __METHOD__, $value));
        if (auth()->check()) {
            $groupId = clamp((int) $value, 0, 2_147_483_646);

            /** @var User $user */
            $user    = auth()->user();
            Log::debug(sprintf('User authenticated as %s', $user->email));

            /** @var null|TransactionGroup $group */
            $group   = $user->transactionGroups()->with(['transactionJournals', 'transactionJournals.transactions'])->where('transaction_groups.id', $groupId)->first(['transaction_groups.*']);
            if (null !== $group) {
                Log::debug(sprintf('Found group #%d.', $group->id));

                return $group;
            }

            throw new NotFoundHttpException();
        }
        Log::debug('Found no group.');

        throw new AuthenticationException();
    }

    public function transactionJournals(): HasMany
    {
        return $this->hasMany(TransactionJournal::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function userGroup(): BelongsTo
    {
        return $this->belongsTo(UserGroup::class);
    }

    #[Override]
    protected function casts(): array
    {
        return [
            'id'            => 'integer',
            'created_at'    => 'datetime',
            'updated_at'    => 'datetime',
            'deleted_at'    => 'datetime',
            'title'         => 'string',
            'date'          => 'datetime',
            'user_id'       => 'integer',
            'user_group_id' => 'integer',
        ];
    }
}
