<?php

/**
 * AvailableBudget.php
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

use Carbon\Carbon;
use FireflyIII\Handlers\Observer\AvailableBudgetObserver;
use FireflyIII\Support\Models\ReturnsIntegerIdTrait;
use FireflyIII\Support\Models\ReturnsIntegerUserIdTrait;
use FireflyIII\User;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Override;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

/**
 * @property User                            $user
 * @property TransactionCurrency             $transactionCurrency
 * @property Carbon                          $start_date
 * @property Carbon                          $end_date
 * @property string                          $amount
 * @property int                             $id
 * @property null|\Illuminate\Support\Carbon $created_at
 * @property null|\Illuminate\Support\Carbon $updated_at
 * @property null|\Illuminate\Support\Carbon $deleted_at
 * @property int                             $user_id
 * @property int                             $user_group_id
 * @property int                             $transaction_currency_id
 * @property null|string                     $start_date_tz
 * @property null|string                     $end_date_tz
 * @property null|string                     $native_amount
 *
 * @method static AvailableBudget|\Illuminate\Database\Eloquent\Builder<static> newModelQuery()
 * @method static AvailableBudget|\Illuminate\Database\Eloquent\Builder<static> newQuery()
 * @method static AvailableBudget|\Illuminate\Database\Eloquent\Builder<static> onlyTrashed()
 * @method static AvailableBudget|\Illuminate\Database\Eloquent\Builder<static> query()
 * @method static AvailableBudget|\Illuminate\Database\Eloquent\Builder<static> whereAmount($value)
 * @method static AvailableBudget|\Illuminate\Database\Eloquent\Builder<static> whereCreatedAt($value)
 * @method static AvailableBudget|\Illuminate\Database\Eloquent\Builder<static> whereDeletedAt($value)
 * @method static AvailableBudget|\Illuminate\Database\Eloquent\Builder<static> whereEndDate($value)
 * @method static AvailableBudget|\Illuminate\Database\Eloquent\Builder<static> whereEndDateTz($value)
 * @method static AvailableBudget|\Illuminate\Database\Eloquent\Builder<static> whereId($value)
 * @method static AvailableBudget|\Illuminate\Database\Eloquent\Builder<static> whereNativeAmount($value)
 * @method static AvailableBudget|\Illuminate\Database\Eloquent\Builder<static> whereStartDate($value)
 * @method static AvailableBudget|\Illuminate\Database\Eloquent\Builder<static> whereStartDateTz($value)
 * @method static AvailableBudget|\Illuminate\Database\Eloquent\Builder<static> whereTransactionCurrencyId($value)
 * @method static AvailableBudget|\Illuminate\Database\Eloquent\Builder<static> whereUpdatedAt($value)
 * @method static AvailableBudget|\Illuminate\Database\Eloquent\Builder<static> whereUserGroupId($value)
 * @method static AvailableBudget|\Illuminate\Database\Eloquent\Builder<static> whereUserId($value)
 * @method static AvailableBudget|\Illuminate\Database\Eloquent\Builder<static> withTrashed(bool $withTrashed = true)
 * @method static AvailableBudget|\Illuminate\Database\Eloquent\Builder<static> withoutTrashed()
 */
#[ObservedBy([AvailableBudgetObserver::class])]
final class AvailableBudget extends Model
{
    use ReturnsIntegerIdTrait;
    use ReturnsIntegerUserIdTrait;
    use SoftDeletes;

    #[Override]
    protected $fillable = [
        'user_id',
        'user_group_id',
        'transaction_currency_id',
        'amount',
        'start_date',
        'end_date',
        'start_date_tz',
        'end_date_tz',
        'native_amount',
    ];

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
            $availableBudgetId = clamp((int) $value, 0, 2_147_483_646);

            /** @var User $user */
            $user              = auth()->user();

            /** @var null|AvailableBudget $availableBudget */
            $availableBudget   = $user->availableBudgets()->find($availableBudgetId);
            if (null !== $availableBudget) {
                return $availableBudget;
            }

            throw new NotFoundHttpException();
        }

        throw new AuthenticationException();
    }

    public function amount(): Attribute
    {
        return Attribute::make(get: static fn ($value): string => (string) $value);
    }

    public function endDate(): Attribute
    {
        return Attribute::make(get: static fn (string $value): Carbon => Carbon::parse($value), set: static fn (Carbon $value): string => $value->format('Y-m-d'));
    }

    public function startDate(): Attribute
    {
        return Attribute::make(get: static fn (string $value): Carbon => Carbon::parse($value), set: static fn (Carbon $value): string => $value->format('Y-m-d'));
    }

    public function transactionCurrency(): BelongsTo
    {
        return $this->belongsTo(TransactionCurrency::class);
    }

    public function transactionCurrencyId(): Attribute
    {
        return Attribute::make(get: static fn ($value): int => (int) $value);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    #[Override]
    protected function casts(): array
    {
        return [
            'created_at'              => 'datetime',
            'updated_at'              => 'datetime',
            'deleted_at'              => 'datetime',
            'start_date'              => 'date',
            'end_date'                => 'date',
            'transaction_currency_id' => 'int',
            'amount'                  => 'string',
            'native_amount'           => 'string',
            'user_id'                 => 'integer',
            'user_group_id'           => 'integer',
        ];
    }
}
