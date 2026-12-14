<?php

/**
 * Transaction.php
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
use FireflyIII\Handlers\Observer\TransactionObserver;
use FireflyIII\Support\Models\ReturnsIntegerIdTrait;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Override;

/**
 * @property null|Account                    $account
 * @property TransactionCurrency             $transactionCurrency
 * @property null|TransactionCurrency        $foreignCurrency
 * @property null|string                     $balance_before
 * @property null|string                     $balance_after
 * @property null|string                     $foreign_amount
 * @property string                          $amount
 * @property int                             $id
 * @property null|\Illuminate\Support\Carbon $created_at
 * @property null|\Illuminate\Support\Carbon $updated_at
 * @property null|\Illuminate\Support\Carbon $deleted_at
 * @property bool                            $reconciled
 * @property int                             $account_id
 * @property int                             $transaction_journal_id
 * @property null|string                     $description
 * @property null|int                        $transaction_currency_id
 * @property bool                            $balance_dirty
 * @property null|int                        $foreign_currency_id
 * @property int                             $identifier
 * @property null|string                     $native_amount
 * @property null|string                     $native_foreign_amount
 * @property Collection<int, Budget>         $budgets
 * @property null|int                        $budgets_count
 * @property Collection<int, Category>       $categories
 * @property null|int                        $categories_count
 * @property null|TransactionJournal         $transactionJournal
 *
 * @method static Builder<static>|Transaction after(\Carbon\Carbon $date)
 * @method static Builder<static>|Transaction before(\Carbon\Carbon $date)
 * @method static Builder<static>|Transaction newModelQuery()
 * @method static Builder<static>|Transaction newQuery()
 * @method static Builder<static>|Transaction onlyTrashed()
 * @method static Builder<static>|Transaction query()
 * @method static Builder<static>|Transaction transactionTypes(array $types)
 * @method static Builder<static>|Transaction whereAccountId($value)
 * @method static Builder<static>|Transaction whereAmount($value)
 * @method static Builder<static>|Transaction whereBalanceAfter($value)
 * @method static Builder<static>|Transaction whereBalanceBefore($value)
 * @method static Builder<static>|Transaction whereBalanceDirty($value)
 * @method static Builder<static>|Transaction whereCreatedAt($value)
 * @method static Builder<static>|Transaction whereDeletedAt($value)
 * @method static Builder<static>|Transaction whereDescription($value)
 * @method static Builder<static>|Transaction whereForeignAmount($value)
 * @method static Builder<static>|Transaction whereForeignCurrencyId($value)
 * @method static Builder<static>|Transaction whereId($value)
 * @method static Builder<static>|Transaction whereIdentifier($value)
 * @method static Builder<static>|Transaction whereNativeAmount($value)
 * @method static Builder<static>|Transaction whereNativeForeignAmount($value)
 * @method static Builder<static>|Transaction whereReconciled($value)
 * @method static Builder<static>|Transaction whereTransactionCurrencyId($value)
 * @method static Builder<static>|Transaction whereTransactionJournalId($value)
 * @method static Builder<static>|Transaction whereUpdatedAt($value)
 * @method static Builder<static>|Transaction withTrashed(bool $withTrashed = true)
 * @method static Builder<static>|Transaction withoutTrashed()
 */
#[ObservedBy([TransactionObserver::class])]
final class Transaction extends Model
{
    use ReturnsIntegerIdTrait;
    use SoftDeletes;

    #[Override]
    protected $fillable = [
        'account_id',
        'transaction_journal_id',
        'description',
        'amount',
        'native_amount',
        'native_foreign_amount',
        'identifier',
        'transaction_currency_id',
        'foreign_currency_id',
        'foreign_amount',
        'reconciled',
    ];

    #[Override]
    protected $hidden   = ['encrypted'];

    /**
     * Check if a table is joined.
     */
    public static function isJoined(Builder $query, string $table): bool
    {
        $joins = $query->getQuery()->joins;

        foreach ($joins as $join) {
            if ($join->table === $table) {
                return true;
            }
        }

        return false;
    }

    /**
     * Get the account this object belongs to.
     */
    public function account(): BelongsTo
    {
        return $this->belongsTo(Account::class);
    }

    public function accountId(): Attribute
    {
        return Attribute::make(get: static fn ($value): int => (int) $value);
    }

    /**
     * Check for transactions AFTER a specified date.
     */
    #[Scope]
    public function after(Builder $query, Carbon $date): void
    {
        if (!self::isJoined($query, 'transaction_journals')) {
            $query->leftJoin('transaction_journals', 'transaction_journals.id', '=', 'transactions.transaction_journal_id');
        }
        $query->where('transaction_journals.date', '>=', $date->format('Y-m-d 00:00:00'));
    }

    /**
     * Get the amount
     */
    public function amount(): Attribute
    {
        return Attribute::make(get: static fn ($value): string => (string) $value);
    }

    public function balanceDirty(): Attribute
    {
        return Attribute::make(get: static fn ($value): bool => 1 === (int) $value);
    }

    /**
     * Check for transactions BEFORE the specified date.
     */
    #[Scope]
    public function before(Builder $query, Carbon $date): void
    {
        if (!self::isJoined($query, 'transaction_journals')) {
            $query->leftJoin('transaction_journals', 'transaction_journals.id', '=', 'transactions.transaction_journal_id');
        }
        $query->where('transaction_journals.date', '<=', $date->format('Y-m-d 23:59:59'));
    }

    /**
     * Get the budget(s) this object belongs to.
     */
    public function budgets(): BelongsToMany
    {
        return $this->belongsToMany(Budget::class);
    }

    /**
     * Get the category(ies) this object belongs to.
     */
    public function categories(): BelongsToMany
    {
        return $this->belongsToMany(Category::class);
    }

    /**
     * Get the foreign amount
     */
    public function foreignAmount(): Attribute
    {
        return Attribute::make(get: static fn ($value): string => (string) $value);
    }

    /**
     * Get the currency this object belongs to.
     */
    public function foreignCurrency(): BelongsTo
    {
        return $this->belongsTo(TransactionCurrency::class, 'foreign_currency_id');
    }

    /**
     * @param mixed $value
     */
    public function setAmountAttribute($value): void
    {
        $this->attributes['amount'] = (string) $value;
    }

    public function transactionCurrency(): BelongsTo
    {
        return $this->belongsTo(TransactionCurrency::class);
    }

    public function transactionJournal(): BelongsTo
    {
        return $this->belongsTo(TransactionJournal::class);
    }

    public function transactionJournalId(): Attribute
    {
        return Attribute::make(get: static fn ($value): int => (int) $value);
    }

    #[Scope]
    public function transactionTypes(Builder $query, array $types): void
    {
        if (!self::isJoined($query, 'transaction_journals')) {
            $query->leftJoin('transaction_journals', 'transaction_journals.id', '=', 'transactions.transaction_journal_id');
        }

        if (!self::isJoined($query, 'transaction_types')) {
            $query->leftJoin('transaction_types', 'transaction_types.id', '=', 'transaction_journals.transaction_type_id');
        }
        $query->whereIn('transaction_types.type', $types);
    }

    #[Override]
    protected function casts(): array
    {
        return [
            'created_at'            => 'datetime',
            'updated_at'            => 'datetime',
            'deleted_at'            => 'datetime',
            'identifier'            => 'int',
            'encrypted'             => 'boolean', // model does not have these fields though
            'bill_name_encrypted'   => 'boolean',
            'reconciled'            => 'boolean',
            'balance_dirty'         => 'boolean',
            'balance_before'        => 'string',
            'balance_after'         => 'string',
            'date'                  => 'datetime',
            'amount'                => 'string',
            'foreign_amount'        => 'string',
            'native_amount'         => 'string',
            'native_foreign_amount' => 'string',
        ];
    }
}
