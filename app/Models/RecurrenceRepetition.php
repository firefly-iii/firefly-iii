<?php

/**
 * RecurrenceRepetition.php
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

/**
 * @property int             $id
 * @property null|Carbon     $created_at
 * @property null|Carbon     $updated_at
 * @property null|Carbon     $deleted_at
 * @property int             $recurrence_id
 * @property string          $repetition_type
 * @property string          $repetition_moment
 * @property int             $repetition_skip
 * @property int             $weekend
 * @property null|Recurrence $recurrence
 *
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RecurrenceRepetition newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RecurrenceRepetition newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RecurrenceRepetition onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RecurrenceRepetition query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RecurrenceRepetition whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RecurrenceRepetition whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RecurrenceRepetition whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RecurrenceRepetition whereRecurrenceId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RecurrenceRepetition whereRepetitionMoment($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RecurrenceRepetition whereRepetitionSkip($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RecurrenceRepetition whereRepetitionType($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RecurrenceRepetition whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RecurrenceRepetition whereWeekend($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RecurrenceRepetition withTrashed(bool $withTrashed = true)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RecurrenceRepetition withoutTrashed()
 */
final class RecurrenceRepetition extends Model
{
    use ReturnsIntegerIdTrait;
    use SoftDeletes;

    public function recurrence(): BelongsTo
    {
        return $this->belongsTo(Recurrence::class);
    }

    #[Override]
    protected $fillable = ['recurrence_id', 'weekend', 'repetition_type', 'repetition_moment', 'repetition_skip'];

    #[Override]
    protected $table    = 'recurrences_repetitions';

    public function recurrenceId(): Attribute
    {
        return Attribute::make(get: static fn ($value): int => (int) $value);
    }

    public function repetitionSkip(): Attribute
    {
        return Attribute::make(get: static fn ($value): int => (int) $value);
    }

    public function weekend(): Attribute
    {
        return Attribute::make(get: static fn ($value): int => (int) $value);
    }

    #[Override]
    protected function casts(): array
    {
        return [
            'created_at'        => 'datetime',
            'updated_at'        => 'datetime',
            'deleted_at'        => 'datetime',
            'repetition_type'   => 'string',
            'repetition_moment' => 'string',
            'repetition_skip'   => 'int',
            'weekend'           => 'int',
        ];
    }
}
