<?php

/**
 * CurrencyExchangeRate.php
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
use FireflyIII\Casts\SeparateTimezoneCaster;
use FireflyIII\Support\Models\ReturnsIntegerIdTrait;
use FireflyIII\Support\Models\ReturnsIntegerUserIdTrait;
use FireflyIII\User;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Override;

/**
 * @property Carbon                          $date
 * @property string                          $rate
 * @property int                             $id
 * @property null|\Illuminate\Support\Carbon $created_at
 * @property null|\Illuminate\Support\Carbon $updated_at
 * @property null|\Illuminate\Support\Carbon $deleted_at
 * @property int                             $user_id
 * @property int                             $user_group_id
 * @property int                             $from_currency_id
 * @property int                             $to_currency_id
 * @property null|string                     $date_tz
 * @property string                          $user_rate
 * @property null|TransactionCurrency        $fromCurrency
 * @property null|TransactionCurrency        $toCurrency
 * @property User                            $user
 * @property null|UserGroup                  $userGroup
 *
 * @method static CurrencyExchangeRate|\Illuminate\Database\Eloquent\Builder<static> newModelQuery()
 * @method static CurrencyExchangeRate|\Illuminate\Database\Eloquent\Builder<static> newQuery()
 * @method static CurrencyExchangeRate|\Illuminate\Database\Eloquent\Builder<static> onlyTrashed()
 * @method static CurrencyExchangeRate|\Illuminate\Database\Eloquent\Builder<static> query()
 * @method static CurrencyExchangeRate|\Illuminate\Database\Eloquent\Builder<static> whereCreatedAt($value)
 * @method static CurrencyExchangeRate|\Illuminate\Database\Eloquent\Builder<static> whereDate($value)
 * @method static CurrencyExchangeRate|\Illuminate\Database\Eloquent\Builder<static> whereDateTz($value)
 * @method static CurrencyExchangeRate|\Illuminate\Database\Eloquent\Builder<static> whereDeletedAt($value)
 * @method static CurrencyExchangeRate|\Illuminate\Database\Eloquent\Builder<static> whereFromCurrencyId($value)
 * @method static CurrencyExchangeRate|\Illuminate\Database\Eloquent\Builder<static> whereId($value)
 * @method static CurrencyExchangeRate|\Illuminate\Database\Eloquent\Builder<static> whereRate($value)
 * @method static CurrencyExchangeRate|\Illuminate\Database\Eloquent\Builder<static> whereToCurrencyId($value)
 * @method static CurrencyExchangeRate|\Illuminate\Database\Eloquent\Builder<static> whereUpdatedAt($value)
 * @method static CurrencyExchangeRate|\Illuminate\Database\Eloquent\Builder<static> whereUserGroupId($value)
 * @method static CurrencyExchangeRate|\Illuminate\Database\Eloquent\Builder<static> whereUserId($value)
 * @method static CurrencyExchangeRate|\Illuminate\Database\Eloquent\Builder<static> whereUserRate($value)
 * @method static CurrencyExchangeRate|\Illuminate\Database\Eloquent\Builder<static> withTrashed(bool $withTrashed = true)
 * @method static CurrencyExchangeRate|\Illuminate\Database\Eloquent\Builder<static> withoutTrashed()
 */
final class CurrencyExchangeRate extends Model
{
    use ReturnsIntegerIdTrait;
    use ReturnsIntegerUserIdTrait;
    use SoftDeletes;

    #[Override]
    protected $fillable = ['user_id', 'user_group_id', 'from_currency_id', 'to_currency_id', 'date', 'date_tz', 'rate'];

    public function fromCurrency(): BelongsTo
    {
        return $this->belongsTo(TransactionCurrency::class, 'from_currency_id');
    }

    public function fromCurrencyId(): Attribute
    {
        return Attribute::make(get: static fn ($value): int => (int) $value);
    }

    public function rate(): Attribute
    {
        return Attribute::make(get: static fn ($value): string => (string) $value);
    }

    public function toCurrency(): BelongsTo
    {
        return $this->belongsTo(TransactionCurrency::class, 'to_currency_id');
    }

    public function toCurrencyId(): Attribute
    {
        return Attribute::make(get: static fn ($value): int => (int) $value);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function userGroup(): BelongsTo
    {
        return $this->belongsTo(UserGroup::class);
    }

    public function userRate(): Attribute
    {
        return Attribute::make(get: static fn ($value): string => (string) $value);
    }

    #[Override]
    protected function casts(): array
    {
        return [
            'created_at'       => 'datetime',
            'updated_at'       => 'datetime',
            'user_id'          => 'integer',
            'user_group_id'    => 'integer',
            'from_currency_id' => 'integer',
            'to_currency_id'   => 'integer',
            'date'             => SeparateTimezoneCaster::class,
            'rate'             => 'string',
            'user_rate'        => 'string',
        ];
    }
}
