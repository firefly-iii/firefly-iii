<?php

/*
 * PeriodStatistic.php
 * Copyright (c) 2026 james@firefly-iii.org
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
use FireflyIII\Support\Models\ReturnsIntegerUserIdTrait;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Override;

/**
 * @property Carbon                          $start
 * @property Carbon                          $end
 * @property string                          $amount
 * @property int                             $id
 * @property null|\Illuminate\Support\Carbon $created_at
 * @property null|\Illuminate\Support\Carbon $updated_at
 * @property int                             $user_group_id
 * @property null|int                        $primary_statable_id
 * @property null|string                     $primary_statable_type
 * @property null|int                        $secondary_statable_id
 * @property null|string                     $secondary_statable_type
 * @property null|int                        $tertiary_statable_id
 * @property null|string                     $tertiary_statable_type
 * @property int                             $transaction_currency_id
 * @property null|string                     $start_tz
 * @property null|string                     $end_tz
 * @property string                          $type
 * @property int                             $count
 * @property null|Builder|Model              $primaryStatable
 * @property null|Builder|Model              $secondaryStatable
 * @property null|Builder|Model              $tertiaryStatable
 * @property UserGroup                       $userGroup
 * @property int                             $user_id
 *
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PeriodStatistic newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PeriodStatistic newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PeriodStatistic query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PeriodStatistic whereAmount($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PeriodStatistic whereCount($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PeriodStatistic whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PeriodStatistic whereEnd($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PeriodStatistic whereEndTz($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PeriodStatistic whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PeriodStatistic wherePrimaryStatableId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PeriodStatistic wherePrimaryStatableType($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PeriodStatistic whereSecondaryStatableId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PeriodStatistic whereSecondaryStatableType($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PeriodStatistic whereStart($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PeriodStatistic whereStartTz($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PeriodStatistic whereTertiaryStatableId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PeriodStatistic whereTertiaryStatableType($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PeriodStatistic whereTransactionCurrencyId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PeriodStatistic whereType($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PeriodStatistic whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PeriodStatistic whereUserGroupId($value)
 */
final class PeriodStatistic extends Model
{
    use ReturnsIntegerUserIdTrait;

    public function count(): Attribute
    {
        return Attribute::make(get: static fn ($value): int => (int) $value);
    }

    public function primaryStatable(): MorphTo
    {
        return $this->morphTo();
    }

    public function secondaryStatable(): MorphTo
    {
        return $this->morphTo();
    }

    public function tertiaryStatable(): MorphTo
    {
        return $this->morphTo();
    }

    public function userGroup(): BelongsTo
    {
        return $this->belongsTo(UserGroup::class);
    }

    #[Override]
    protected function casts(): array
    {
        return [
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
            'start'      => SeparateTimezoneCaster::class,
            'end'        => SeparateTimezoneCaster::class,
        ];
    }
}
