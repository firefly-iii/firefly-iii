<?php

/**
 * AccountMeta.php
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
use Override;

use function Safe\json_decode;
use function Safe\json_encode;

/**
 * @property int $id
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property int $account_id
 * @property string $name
 * @property string $data
 * @property-read \FireflyIII\Models\Account|null $account
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AccountMeta newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AccountMeta newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AccountMeta query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AccountMeta whereAccountId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AccountMeta whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AccountMeta whereData($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AccountMeta whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AccountMeta whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AccountMeta whereUpdatedAt($value)
 */
final class AccountMeta extends Model
{
    use ReturnsIntegerIdTrait;

    #[Override]
    protected $fillable = ['account_id', 'name', 'data'];
    #[Override]
    protected $table    = 'account_meta';

    public function account(): BelongsTo
    {
        return $this->belongsTo(Account::class);
    }

    public function data(): Attribute
    {
        return Attribute::make(
            get: static fn (mixed $value): string => (string) json_decode((string) $value, true),
            set: static fn (mixed $value): array => ['data' => json_encode($value)]
        );
    }

    #[Override]
    protected function casts(): array
    {
        return ['created_at' => 'datetime', 'updated_at' => 'datetime'];
    }
}
