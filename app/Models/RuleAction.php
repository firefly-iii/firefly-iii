<?php

/**
 * RuleAction.php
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
use FireflyIII\Support\Facades\AppConfiguration;
use FireflyIII\Support\Models\ReturnsIntegerIdTrait;
use FireflyIII\TransactionRules\Expressions\ActionExpression;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Log;
use Override;
use Symfony\Component\ExpressionLanguage\SyntaxError;

/**
 * @property int                             $id
 * @property null|\Illuminate\Support\Carbon $created_at
 * @property null|\Illuminate\Support\Carbon $updated_at
 * @property int                             $rule_id
 * @property string                          $action_type
 * @property string                          $action_value
 * @property int                             $order
 * @property bool                            $active
 * @property bool                            $stop_processing
 * @property null|Rule                       $rule
 *
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RuleAction newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RuleAction newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RuleAction query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RuleAction whereActionType($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RuleAction whereActionValue($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RuleAction whereActive($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RuleAction whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RuleAction whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RuleAction whereOrder($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RuleAction whereRuleId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RuleAction whereStopProcessing($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RuleAction whereUpdatedAt($value)
 */
final class RuleAction extends Model
{
    use ReturnsIntegerIdTrait;

    #[Override]
    protected $fillable = ['rule_id', 'action_type', 'action_value', 'order', 'active', 'stop_processing'];

    public function getValue(array $journal): string
    {
        if (false === AppConfiguration::get('enable_expression_engine', false)->data) {
            Log::debug('Expression engine is disabled, returning action value as string.');

            return (string) $this->action_value;
        }
        if (true === AppConfiguration::get('enable_expression_engine', false)->data && str_starts_with($this->action_value, '\=')) {
            // return literal string.
            return substr($this->action_value, 1);
        }
        $expr = new ActionExpression($this->action_value);

        try {
            $journal = $this->sanitizeJournal($journal);
            $result  = $expr->evaluate($journal);
        } catch (SyntaxError $e) {
            Log::error(sprintf('Expression engine failed to evaluate expression "%s" with error "%s".', $this->action_value, $e->getMessage()));
            $result = (string) $this->action_value;
        }
        Log::debug(sprintf('Expression engine is enabled, result of expression "%s" is "%s".', $this->action_value, $result));

        return $result;
    }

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

    private function sanitizeJournal(array $journal): array
    {
        $journal['date'] = $journal['date']->toW3cString();
        if (array_key_exists('created_at', $journal) && $journal['created_at'] instanceof Carbon) {
            $journal['created_at'] = $journal['created_at']->toW3cString();
        }
        if (array_key_exists('updated_at', $journal) && $journal['updated_at'] instanceof Carbon) {
            $journal['updated_at'] = $journal['updated_at']->toW3cString();
        }

        return $journal;
    }
}
