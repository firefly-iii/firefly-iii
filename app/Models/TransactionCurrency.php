<?php

/**
 * TransactionCurrency.php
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

use FireflyIII\Support\Facades\Amount;
use FireflyIII\Support\Models\ReturnsIntegerIdTrait;
use FireflyIII\User;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Log;
use Override;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

/**
 * @property int                                 $id
 * @property null|Carbon                         $created_at
 * @property null|Carbon                         $updated_at
 * @property null|Carbon                         $deleted_at
 * @property bool                                $enabled
 * @property string                              $code
 * @property string                              $name
 * @property string                              $symbol
 * @property int                                 $decimal_places
 * @property Collection<int, BudgetLimit>        $budgetLimits
 * @property null|int                            $budget_limits_count
 * @property Collection<int, TransactionJournal> $transactionJournals
 * @property null|int                            $transaction_journals_count
 * @property Collection<int, Transaction>        $transactions
 * @property null|int                            $transactions_count
 * @property Collection<int, UserGroup>          $userGroups
 * @property null|int                            $user_groups_count
 * @property Collection<int, User>               $users
 * @property null|int                            $users_count
 *
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionCurrency newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionCurrency newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionCurrency onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionCurrency query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionCurrency whereCode($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionCurrency whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionCurrency whereDecimalPlaces($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionCurrency whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionCurrency whereEnabled($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionCurrency whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionCurrency whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionCurrency whereSymbol($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionCurrency whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionCurrency withTrashed(bool $withTrashed = true)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionCurrency withoutTrashed()
 */
final class TransactionCurrency extends Model
{
    use ReturnsIntegerIdTrait;
    use SoftDeletes;

    public ?bool $userGroupEnabled = null;
    public ?bool $userGroupNative  = null;

    #[Override]
    protected $fillable            = ['name', 'code', 'symbol', 'decimal_places', 'enabled'];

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
            $currencyId = clamp((int) $value, 0, 2_147_483_646);
            $currency   = self::find($currencyId);
            if (null !== $currency) {
                $currency->refreshForUser(auth()->user());

                return $currency;
            }

            throw new NotFoundHttpException();
        }

        throw new AuthenticationException();
    }

    public function budgetLimits(): HasMany
    {
        return $this->hasMany(BudgetLimit::class);
    }

    public function decimalPlaces(): Attribute
    {
        return Attribute::make(get: static fn ($value): int => (int) $value);
    }

    public function refreshForUser(User $user): void
    {
        Log::debug(sprintf('refreshForUser(#%d, "%s")', $user->id, $this->code));
        $current                = $user->userGroup->currencies()->where('transaction_currencies.id', $this->id)->first();
        $native                 = Amount::getPrimaryCurrencyByUserGroup($user->userGroup);

        Log::debug(sprintf('Current is "%s"', $current?->code));
        Log::debug(sprintf('Native  is %s', $native->code));

        $this->userGroupNative  = $native->id === $this->id;
        $this->userGroupEnabled = null !== $current;
    }

    public function transactionJournals(): HasMany
    {
        return $this->hasMany(TransactionJournal::class);
    }

    public function transactions(): HasMany
    {
        return $this->hasMany(Transaction::class);
    }

    /**
     * Link to user groups
     */
    public function userGroups(): BelongsToMany
    {
        return $this->belongsToMany(UserGroup::class)->withTimestamps()->withPivot('group_default');
    }

    /**
     * Link to users
     */
    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class)->withTimestamps()->withPivot('user_default');
    }

    #[Override]
    protected function casts(): array
    {
        return [
            'created_at'     => 'datetime',
            'updated_at'     => 'datetime',
            'deleted_at'     => 'datetime',
            'decimal_places' => 'int',
            'enabled'        => 'bool',
        ];
    }
}
