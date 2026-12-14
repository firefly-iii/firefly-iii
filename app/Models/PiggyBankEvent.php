<?php

/**
 * PiggyBankEvent.php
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
use FireflyIII\Handlers\Observer\PiggyBankEventObserver;
use FireflyIII\Support\Models\ReturnsIntegerIdTrait;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Override;

/**
 * @property Carbon                          $date
 * @property null|PiggyBank                  $piggyBank
 * @property int                             $id
 * @property null|\Illuminate\Support\Carbon $created_at
 * @property null|\Illuminate\Support\Carbon $updated_at
 * @property int                             $piggy_bank_id
 * @property null|int                        $transaction_journal_id
 * @property null|string                     $date_tz
 * @property string                          $amount
 * @property null|string                     $native_amount
 * @property null|TransactionJournal         $transactionJournal
 *
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PiggyBankEvent newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PiggyBankEvent newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PiggyBankEvent query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PiggyBankEvent whereAmount($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PiggyBankEvent whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PiggyBankEvent whereDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PiggyBankEvent whereDateTz($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PiggyBankEvent whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PiggyBankEvent whereNativeAmount($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PiggyBankEvent wherePiggyBankId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PiggyBankEvent whereTransactionJournalId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PiggyBankEvent whereUpdatedAt($value)
 */
#[ObservedBy([PiggyBankEventObserver::class])]
final class PiggyBankEvent extends Model
{
    use ReturnsIntegerIdTrait;

    #[Override]
    protected $fillable = ['piggy_bank_id', 'transaction_journal_id', 'date', 'date_tz', 'amount', 'native_amount'];

    #[Override]
    protected $hidden   = ['amount_encrypted'];

    /**
     * Get the amount
     */
    public function amount(): Attribute
    {
        return Attribute::make(get: static fn ($value): string => (string) $value);
    }

    public function piggyBank(): BelongsTo
    {
        return $this->belongsTo(PiggyBank::class);
    }

    public function piggyBankId(): Attribute
    {
        return Attribute::make(get: static fn ($value): int => (int) $value);
    }

    /**
     * @param mixed $value
     */
    public function setAmountAttribute($value): void
    {
        $this->attributes['amount'] = (string) $value;
    }

    public function transactionJournal(): BelongsTo
    {
        return $this->belongsTo(TransactionJournal::class);
    }

    #[Override]
    protected function casts(): array
    {
        return [
            'created_at'    => 'datetime',
            'updated_at'    => 'datetime',
            'date'          => SeparateTimezoneCaster::class,
            'amount'        => 'string',
            'native_amount' => 'string',
        ];
    }
}
