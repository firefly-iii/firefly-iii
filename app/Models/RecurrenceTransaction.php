<?php

/**
 * RecurrenceTransaction.php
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

use FireflyIII\Handlers\Observer\DeletedRecurrenceTransactionObserver;
use FireflyIII\Support\Models\ReturnsIntegerIdTrait;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;
use Override;

/**
 * @property int                                        $id
 * @property null|Carbon                                $created_at
 * @property null|Carbon                                $updated_at
 * @property null|Carbon                                $deleted_at
 * @property int                                        $recurrence_id
 * @property int                                        $transaction_currency_id
 * @property null|int                                   $transaction_type_id
 * @property null|int                                   $foreign_currency_id
 * @property int                                        $source_id
 * @property int                                        $destination_id
 * @property string                                     $amount
 * @property string                                     $foreign_amount
 * @property string                                     $description
 * @property null|Account                               $destinationAccount
 * @property null|TransactionCurrency                   $foreignCurrency
 * @property null|Recurrence                            $recurrence
 * @property Collection<int, RecurrenceTransactionMeta> $recurrenceTransactionMeta
 * @property null|int                                   $recurrence_transaction_meta_count
 * @property null|Account                               $sourceAccount
 * @property null|TransactionCurrency                   $transactionCurrency
 * @property null|TransactionType                       $transactionType
 * @property int                                        $user_id
 *
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RecurrenceTransaction newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RecurrenceTransaction newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RecurrenceTransaction onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RecurrenceTransaction query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RecurrenceTransaction whereAmount($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RecurrenceTransaction whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RecurrenceTransaction whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RecurrenceTransaction whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RecurrenceTransaction whereDestinationId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RecurrenceTransaction whereForeignAmount($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RecurrenceTransaction whereForeignCurrencyId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RecurrenceTransaction whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RecurrenceTransaction whereRecurrenceId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RecurrenceTransaction whereSourceId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RecurrenceTransaction whereTransactionCurrencyId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RecurrenceTransaction whereTransactionTypeId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RecurrenceTransaction whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RecurrenceTransaction withTrashed(bool $withTrashed = true)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RecurrenceTransaction withoutTrashed()
 */
#[ObservedBy([DeletedRecurrenceTransactionObserver::class])]
final class RecurrenceTransaction extends Model
{
    use ReturnsIntegerIdTrait;
    use SoftDeletes;

    #[Override]
    protected $fillable = [
        'recurrence_id',
        'transaction_currency_id',
        'transaction_type_id',
        'foreign_currency_id',
        'source_id',
        'destination_id',
        'amount',
        'foreign_amount',
        'description',
    ];

    #[Override]
    protected $table    = 'recurrences_transactions';

    public function amount(): Attribute
    {
        return Attribute::make(get: static fn ($value): string => (string) $value);
    }

    public function destinationAccount(): BelongsTo
    {
        return $this->belongsTo(Account::class, 'destination_id');
    }

    public function destinationId(): Attribute
    {
        return Attribute::make(get: static fn ($value): int => (int) $value);
    }

    public function foreignAmount(): Attribute
    {
        return Attribute::make(get: static fn ($value): string => (string) $value);
    }

    public function foreignCurrency(): BelongsTo
    {
        return $this->belongsTo(TransactionCurrency::class);
    }

    public function recurrence(): BelongsTo
    {
        return $this->belongsTo(Recurrence::class);
    }

    public function recurrenceId(): Attribute
    {
        return Attribute::make(get: static fn ($value): int => (int) $value);
    }

    public function recurrenceTransactionMeta(): HasMany
    {
        return $this->hasMany(RecurrenceTransactionMeta::class, 'rt_id');
    }

    public function sourceAccount(): BelongsTo
    {
        return $this->belongsTo(Account::class, 'source_id');
    }

    public function sourceId(): Attribute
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

    public function transactionType(): BelongsTo
    {
        return $this->belongsTo(TransactionType::class);
    }

    public function userId(): Attribute
    {
        return Attribute::make(get: static fn ($value): int => (int) $value);
    }

    #[Override]
    protected function casts(): array
    {
        return [
            'created_at'     => 'datetime',
            'updated_at'     => 'datetime',
            'deleted_at'     => 'datetime',
            'amount'         => 'string',
            'foreign_amount' => 'string',
            'description'    => 'string',
        ];
    }
}
