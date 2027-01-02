<?php

/**
 * Configuration.php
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
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;
use Override;

use function Safe\json_decode;
use function Safe\json_encode;

/**
 * @property mixed       $data
 * @property int         $id
 * @property null|Carbon $created_at
 * @property null|Carbon $updated_at
 * @property null|Carbon $deleted_at
 * @property string      $name
 *
 * @method static Configuration|\Illuminate\Database\Eloquent\Builder<static> newModelQuery()
 * @method static Configuration|\Illuminate\Database\Eloquent\Builder<static> newQuery()
 * @method static Configuration|\Illuminate\Database\Eloquent\Builder<static> onlyTrashed()
 * @method static Configuration|\Illuminate\Database\Eloquent\Builder<static> query()
 * @method static Configuration|\Illuminate\Database\Eloquent\Builder<static> whereCreatedAt($value)
 * @method static Configuration|\Illuminate\Database\Eloquent\Builder<static> whereData($value)
 * @method static Configuration|\Illuminate\Database\Eloquent\Builder<static> whereDeletedAt($value)
 * @method static Configuration|\Illuminate\Database\Eloquent\Builder<static> whereId($value)
 * @method static Configuration|\Illuminate\Database\Eloquent\Builder<static> whereName($value)
 * @method static Configuration|\Illuminate\Database\Eloquent\Builder<static> whereUpdatedAt($value)
 * @method static Configuration|\Illuminate\Database\Eloquent\Builder<static> withTrashed(bool $withTrashed = true)
 * @method static Configuration|\Illuminate\Database\Eloquent\Builder<static> withoutTrashed()
 */
final class Configuration extends Model
{
    use ReturnsIntegerIdTrait;
    use SoftDeletes;

    #[Override]
    protected $table = 'configuration';

    public function data(): Attribute
    {
        return Attribute::make(get: static fn ($value): mixed => json_decode((string) $value), set: static fn ($value): array => ['data' => json_encode($value)]);
    }

    #[Override]
    protected function casts(): array
    {
        return ['created_at' => 'datetime', 'updated_at' => 'datetime', 'deleted_at' => 'datetime'];
    }
}
