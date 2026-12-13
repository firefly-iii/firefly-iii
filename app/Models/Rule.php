<?php

/**
 * Rule.php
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

use FireflyIII\Handlers\Observer\DeletedRuleObserver;
use FireflyIII\Support\Models\ReturnsIntegerIdTrait;
use FireflyIII\Support\Models\ReturnsIntegerUserIdTrait;
use FireflyIII\User;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Override;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

/**
 * @property User                                                      $user
 * @property Collection<RuleTrigger>                                   $ruleTriggers
 * @property int                                                       $id
 * @property null|Carbon                                               $created_at
 * @property null|Carbon                                               $updated_at
 * @property null|Carbon                                               $deleted_at
 * @property int                                                       $user_id
 * @property int                                                       $user_group_id
 * @property int                                                       $rule_group_id
 * @property string                                                    $title
 * @property null|string                                               $description
 * @property int                                                       $order
 * @property bool                                                      $active
 * @property bool                                                      $stop_processing
 * @property bool                                                      $strict
 * @property \Illuminate\Database\Eloquent\Collection<int, RuleAction> $ruleActions
 * @property null|int                                                  $rule_actions_count
 * @property null|RuleGroup                                            $ruleGroup
 * @property null|int                                                  $rule_triggers_count
 * @property null|UserGroup                                            $userGroup
 *
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Rule newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Rule newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Rule onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Rule query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Rule whereActive($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Rule whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Rule whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Rule whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Rule whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Rule whereOrder($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Rule whereRuleGroupId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Rule whereStopProcessing($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Rule whereStrict($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Rule whereTitle($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Rule whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Rule whereUserGroupId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Rule whereUserId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Rule withTrashed(bool $withTrashed = true)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Rule withoutTrashed()
 */
#[ObservedBy([DeletedRuleObserver::class])]
final class Rule extends Model
{
    use ReturnsIntegerIdTrait;
    use ReturnsIntegerUserIdTrait;
    use SoftDeletes;

    #[Override]
    protected $fillable = ['rule_group_id', 'order', 'active', 'title', 'description', 'user_id', 'user_group_id', 'strict'];

    /**
     * Route binder. Converts the key in the URL to the specified object (or throw 404).
     *
     * @throws NotFoundHttpException
     */
    public static function routeBinder(self|string $value): self
    {
        if ($value instanceof self) {
            $value = (int) $value->id;
        }
        if (auth()->check()) {
            $ruleId = clamp((int) $value, 0, 2_147_483_646);

            /** @var User $user */
            $user   = auth()->user();

            /** @var null|Rule $rule */
            $rule   = $user->rules()->find($ruleId);
            if (null !== $rule) {
                return $rule;
            }

            throw new NotFoundHttpException();
        }

        throw new AuthenticationException();
    }

    public function description(): Attribute
    {
        return Attribute::make(set: static fn ($value): array => ['description' => e($value)]);
    }

    public function order(): Attribute
    {
        return Attribute::make(get: static fn ($value): int => (int) $value);
    }

    public function ruleActions(): HasMany
    {
        return $this->hasMany(RuleAction::class);
    }

    public function ruleGroup(): BelongsTo
    {
        return $this->belongsTo(RuleGroup::class);
    }

    public function ruleGroupId(): Attribute
    {
        return Attribute::make(get: static fn ($value): int => (int) $value);
    }

    public function ruleTriggers(): HasMany
    {
        return $this->hasMany(RuleTrigger::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function userGroup(): BelongsTo
    {
        return $this->belongsTo(UserGroup::class);
    }

    #[Override]
    protected function casts(): array
    {
        return [
            'created_at'      => 'datetime',
            'updated_at'      => 'datetime',
            'deleted_at'      => 'datetime',
            'active'          => 'boolean',
            'order'           => 'int',
            'stop_processing' => 'boolean',
            'id'              => 'int',
            'strict'          => 'boolean',
            'user_id'         => 'integer',
            'user_group_id'   => 'integer',
        ];
    }
}
