<?php

/*
 * WebhookMessage.php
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

use FireflyIII\Handlers\Observer\DeletedWebhookMessageObserver;
use FireflyIII\Support\Models\ReturnsIntegerIdTrait;
use FireflyIII\User;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;
use Override;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

/**
 * @property array|string                    $message
 * @property int                             $id
 * @property null|Carbon                     $created_at
 * @property null|Carbon                     $updated_at
 * @property null|string                     $deleted_at
 * @property bool                            $sent
 * @property bool                            $errored
 * @property int                             $webhook_id
 * @property string                          $uuid
 * @property null|Webhook                    $webhook
 * @property Collection<int, WebhookAttempt> $webhookAttempts
 * @property null|int                        $webhook_attempts_count
 *
 * @method static \Illuminate\Database\Eloquent\Builder<static>|WebhookMessage newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|WebhookMessage newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|WebhookMessage query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|WebhookMessage whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|WebhookMessage whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|WebhookMessage whereErrored($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|WebhookMessage whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|WebhookMessage whereMessage($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|WebhookMessage whereSent($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|WebhookMessage whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|WebhookMessage whereUuid($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|WebhookMessage whereWebhookId($value)
 */
#[ObservedBy([DeletedWebhookMessageObserver::class])]
final class WebhookMessage extends Model
{
    use ReturnsIntegerIdTrait;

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
            $messageId = clamp((int) $value, 0, 2_147_483_646);

            /** @var User $user */
            $user      = auth()->user();

            /** @var null|WebhookMessage $message */
            $message   = self::find($messageId);
            if (null !== $message && $message->webhook->user_id === $user->id) {
                return $message;
            }

            throw new NotFoundHttpException();
        }

        throw new AuthenticationException();
    }

    /**
     * Get the amount
     */
    public function sent(): Attribute
    {
        return Attribute::make(get: static fn ($value): bool => (bool) $value);
    }

    public function webhook(): BelongsTo
    {
        return $this->belongsTo(Webhook::class);
    }

    public function webhookAttempts(): HasMany
    {
        return $this->hasMany(WebhookAttempt::class);
    }

    public function webhookId(): Attribute
    {
        return Attribute::make(get: static fn ($value): int => (int) $value);
    }

    #[Override]
    protected function casts(): array
    {
        return ['sent' => 'boolean', 'errored' => 'boolean', 'uuid' => 'string', 'message' => 'json', 'logs' => 'json'];
    }
}
