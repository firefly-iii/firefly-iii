<?php

/*
 * WebhookAttempt.php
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

use FireflyIII\Support\Models\ReturnsIntegerIdTrait;
use FireflyIII\User;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

/**
 * @property int $id
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property int $webhook_message_id
 * @property int $status_code
 * @property string|null $logs
 * @property string|null $response
 * @property-read \FireflyIII\Models\WebhookMessage $webhookMessage
 * @method static \Illuminate\Database\Eloquent\Builder<static>|WebhookAttempt newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|WebhookAttempt newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|WebhookAttempt onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|WebhookAttempt query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|WebhookAttempt whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|WebhookAttempt whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|WebhookAttempt whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|WebhookAttempt whereLogs($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|WebhookAttempt whereResponse($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|WebhookAttempt whereStatusCode($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|WebhookAttempt whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|WebhookAttempt whereWebhookMessageId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|WebhookAttempt withTrashed(bool $withTrashed = true)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|WebhookAttempt withoutTrashed()
 */
final class WebhookAttempt extends Model
{
    use ReturnsIntegerIdTrait;
    use SoftDeletes;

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
            $attemptId = clamp((int) $value, 0, 2_147_483_646);

            /** @var User $user */
            $user      = auth()->user();

            /** @var null|WebhookAttempt $attempt */
            $attempt   = self::find($attemptId);
            if (null !== $attempt && $attempt->webhookMessage->webhook->user_id === $user->id) {
                return $attempt;
            }

            throw new NotFoundHttpException();
        }

        throw new AuthenticationException();
    }

    public function webhookMessage(): BelongsTo
    {
        return $this->belongsTo(WebhookMessage::class);
    }

    public function webhookMessageId(): Attribute
    {
        return Attribute::make(get: static fn ($value): int => (int) $value);
    }
}
