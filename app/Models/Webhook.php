<?php

/*
 * Webhook.php
 * Copyright (c) 2021 james@firefly-iii.org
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

use FireflyIII\Enums\WebhookDelivery as WebhookDeliveryEnum;
use FireflyIII\Enums\WebhookResponse as WebhookResponseEnum;
use FireflyIII\Enums\WebhookTrigger as WebhookTriggerEnum;
use FireflyIII\Handlers\Observer\DeletedWebhookObserver;
use FireflyIII\Support\Models\ReturnsIntegerIdTrait;
use FireflyIII\Support\Models\ReturnsIntegerUserIdTrait;
use FireflyIII\User;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;
use Override;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

/**
 * @property int                              $id
 * @property null|Carbon                      $created_at
 * @property null|Carbon                      $updated_at
 * @property null|Carbon                      $deleted_at
 * @property int                              $user_id
 * @property int                              $user_group_id
 * @property string                           $title
 * @property string                           $secret
 * @property bool                             $active
 * @property int                              $trigger
 * @property int                              $response
 * @property int                              $delivery
 * @property string                           $url
 * @property User                             $user
 * @property Collection<int, WebhookDelivery> $webhookDeliveries
 * @property null|int                         $webhook_deliveries_count
 * @property Collection<int, WebhookMessage>  $webhookMessages
 * @property null|int                         $webhook_messages_count
 * @property Collection<int, WebhookResponse> $webhookResponses
 * @property null|int                         $webhook_responses_count
 * @property Collection<int, WebhookTrigger>  $webhookTriggers
 * @property null|int                         $webhook_triggers_count
 *
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Webhook newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Webhook newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Webhook onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Webhook query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Webhook whereActive($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Webhook whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Webhook whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Webhook whereDelivery($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Webhook whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Webhook whereResponse($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Webhook whereSecret($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Webhook whereTitle($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Webhook whereTrigger($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Webhook whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Webhook whereUrl($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Webhook whereUserGroupId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Webhook whereUserId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Webhook withTrashed(bool $withTrashed = true)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Webhook withoutTrashed()
 */
#[ObservedBy([DeletedWebhookObserver::class])]
final class Webhook extends Model
{
    use ReturnsIntegerIdTrait;
    use ReturnsIntegerUserIdTrait;
    use SoftDeletes;

    public static function getDeliveries(): array
    {
        $array = [];
        $set   = WebhookDeliveryEnum::cases();
        foreach ($set as $item) {
            $array[$item->value] = $item->name;
        }

        return $array;
    }

    #[Override]
    protected $fillable = ['active', 'trigger', 'response', 'delivery', 'user_id', 'user_group_id', 'url', 'title', 'secret'];

    public static function getDeliveriesForValidation(): array
    {
        $array = [];
        $set   = WebhookDeliveryEnum::cases();
        foreach ($set as $item) {
            $array[$item->name]  = $item->value;
            $array[$item->value] = $item->value;
        }

        return $array;
    }

    public static function getResponses(): array
    {
        $array = [];
        $set   = WebhookResponseEnum::cases();
        foreach ($set as $item) {
            $array[$item->value] = $item->name;
        }

        return $array;
    }

    public static function getResponsesForValidation(): array
    {
        $array = [];
        $set   = WebhookResponseEnum::cases();
        foreach ($set as $item) {
            $array[$item->name]  = $item->value;
            $array[$item->value] = $item->value;
        }

        return $array;
    }

    public static function getTriggers(): array
    {
        $array = [];
        $set   = WebhookTriggerEnum::cases();
        foreach ($set as $item) {
            $array[$item->value] = $item->name;
        }

        return $array;
    }

    public static function getTriggersForValidation(): array
    {
        $array = [];
        $set   = WebhookTriggerEnum::cases();
        foreach ($set as $item) {
            $array[$item->name]  = $item->value;
            $array[$item->value] = $item->value;
        }

        return $array;
    }

    /**
     * Route binder. Converts the key in the URL to the specified object (or throw 404).
     *
     * @throws NotFoundHttpException
     */
    public static function routeBinder(self|string $value): self
    {
        if (auth()->check()) {
            if ($value instanceof self) {
                $value = (int) $value->id;
            }
            $webhookId = clamp((int) $value, 0, 2_147_483_646);

            /** @var User $user */
            $user      = auth()->user();

            /** @var null|Webhook $webhook */
            $webhook   = $user->webhooks()->find($webhookId);
            if (null !== $webhook) {
                return $webhook;
            }
        }

        throw new AuthenticationException();
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function webhookDeliveries(): BelongsToMany
    {
        return $this->belongsToMany(WebhookDelivery::class);
    }

    public function webhookMessages(): HasMany
    {
        return $this->hasMany(WebhookMessage::class);
    }

    public function webhookResponses(): BelongsToMany
    {
        return $this->belongsToMany(WebhookResponse::class);
    }

    public function webhookTriggers(): BelongsToMany
    {
        return $this->belongsToMany(WebhookTrigger::class);
    }

    #[Override]
    protected function casts(): array
    {
        return [
            'active'        => 'boolean',
            'trigger'       => 'integer',
            'response'      => 'integer',
            'delivery'      => 'integer',
            'user_id'       => 'integer',
            'user_group_id' => 'integer',
        ];
    }
}
