<?php

/**
 * AutoBudget.php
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

use FireflyIII\Handlers\Observer\AutoBudgetObserver;
use FireflyIII\Support\Models\ReturnsIntegerIdTrait;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;
use Override;

/**
 * @property TransactionCurrency $transactionCurrency
 * @property int                 $id
 * @property null|Carbon         $created_at
 * @property null|Carbon         $updated_at
 * @property null|Carbon         $deleted_at
 * @property int                 $budget_id
 * @property int                 $transaction_currency_id
 * @property int                 $auto_budget_type
 * @property string              $amount
 * @property string              $period
 * @property null|string         $native_amount
 * @property null|Budget         $budget
 *
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AutoBudget newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AutoBudget newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AutoBudget onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AutoBudget query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AutoBudget whereAmount($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AutoBudget whereAutoBudgetType($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AutoBudget whereBudgetId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AutoBudget whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AutoBudget whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AutoBudget whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AutoBudget whereNativeAmount($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AutoBudget wherePeriod($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AutoBudget whereTransactionCurrencyId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AutoBudget whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AutoBudget withTrashed(bool $withTrashed = true)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AutoBudget withoutTrashed()
 */
#[ObservedBy([AutoBudgetObserver::class])]
final class AutoBudget extends Model
{
    use ReturnsIntegerIdTrait;
    use SoftDeletes;

    public function amount(): Attribute
    {
        return Attribute::make(get: static fn ($value): string => (string) $value);
    }

    #[Override]
    protected $fillable = ['budget_id', 'amount', 'period', 'native_amount'];

    public function budget(): BelongsTo
    {
        return $this->belongsTo(Budget::class);
    }

    public function budgetId(): Attribute
    {
        return Attribute::make(get: static fn ($value): int => (int) $value);
    }

    public function transactionCurrency(): BelongsTo
    {
        return $this->belongsTo(TransactionCurrency::class);
    }

    public function transactionCurrencyId(): Attribute
    {
        return Attribute::make(get: static fn ($value): int => (int) $value);
    }

    #[Override]
    protected function casts(): array
    {
        return ['amount' => 'string', 'native_amount' => 'string'];
    }
}
