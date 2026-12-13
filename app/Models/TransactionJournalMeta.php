<?php

/**
 * TransactionJournalMeta.php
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
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;
use Override;

use function Safe\json_decode;
use function Safe\json_encode;

/**
 * @property TransactionJournal $transactionJournal
 * @property int                $id
 * @property null|Carbon        $created_at
 * @property null|Carbon        $updated_at
 * @property int                $transaction_journal_id
 * @property string             $name
 * @property null|mixed         $data
 * @property string             $hash
 * @property null|Carbon        $deleted_at
 *
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionJournalMeta newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionJournalMeta newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionJournalMeta onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionJournalMeta query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionJournalMeta whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionJournalMeta whereData($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionJournalMeta whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionJournalMeta whereHash($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionJournalMeta whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionJournalMeta whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionJournalMeta whereTransactionJournalId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionJournalMeta whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionJournalMeta withTrashed(bool $withTrashed = true)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionJournalMeta withoutTrashed()
 */
final class TransactionJournalMeta extends Model
{
    use ReturnsIntegerIdTrait;
    use SoftDeletes;

    #[Override]
    protected $fillable = ['transaction_journal_id', 'name', 'data', 'hash'];

    #[Override]
    protected $table    = 'journal_meta';

    public function data(): Attribute
    {
        return Attribute::make(get: static fn ($value): mixed => json_decode((string) $value, false), set: static function ($value): array {
            $data = json_encode($value);

            return ['data' => $data, 'hash' => hash('sha256', $data)];
        });
    }

    public function transactionJournal(): BelongsTo
    {
        return $this->belongsTo(TransactionJournal::class);
    }

    public function transactionJournalId(): Attribute
    {
        return Attribute::make(get: static fn ($value): int => (int) $value);
    }

    #[Override]
    protected function casts(): array
    {
        return ['created_at' => 'datetime', 'updated_at' => 'datetime', 'deleted_at' => 'datetime'];
    }
}
