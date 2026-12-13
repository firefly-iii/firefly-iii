<?php

/**
 * RuleTrigger.php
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
use Illuminate\Support\Carbon;
use Override;

/**
 * @property int         $id
 * @property null|Carbon $created_at
 * @property null|Carbon $updated_at
 * @property int         $rule_id
 * @property string      $trigger_type
 * @property string      $trigger_value
 * @property int         $order
 * @property bool        $active
 * @property bool        $stop_processing
 * @property null|Rule   $rule
 *
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RuleTrigger newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RuleTrigger newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RuleTrigger query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RuleTrigger whereActive($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RuleTrigger whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RuleTrigger whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RuleTrigger whereOrder($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RuleTrigger whereRuleId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RuleTrigger whereStopProcessing($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RuleTrigger whereTriggerType($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RuleTrigger whereTriggerValue($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RuleTrigger whereUpdatedAt($value)
 */
final class RuleTrigger extends Model
{
    use ReturnsIntegerIdTrait;

    #[Override]
    protected $fillable = ['rule_id', 'trigger_type', 'trigger_value', 'order', 'active', 'stop_processing'];

    public function order(): Attribute
    {
        return Attribute::make(get: static fn ($value): int => (int) $value);
    }

    public function rule(): BelongsTo
    {
        return $this->belongsTo(Rule::class);
    }

    public function ruleId(): Attribute
    {
        return Attribute::make(get: static fn ($value): int => (int) $value);
    }

    #[Override]
    protected function casts(): array
    {
        return [
            'created_at'      => 'datetime',
            'updated_at'      => 'datetime',
            'active'          => 'boolean',
            'order'           => 'int',
            'stop_processing' => 'boolean',
        ];
    }
}
