<?php

/*
 * InvitedUser.php
 * Copyright (c) 2022 james@firefly-iii.org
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
use FireflyIII\Support\Models\ReturnsIntegerIdTrait;
use FireflyIII\Support\Models\ReturnsIntegerUserIdTrait;
use FireflyIII\User;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Override;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

/**
 * @property Carbon                          $expires
 * @property int                             $id
 * @property null|\Illuminate\Support\Carbon $created_at
 * @property null|\Illuminate\Support\Carbon $updated_at
 * @property int                             $user_id
 * @property string                          $email
 * @property string                          $invite_code
 * @property null|string                     $expires_tz
 * @property bool                            $redeemed
 * @property User                            $user
 * @property int                             $user_group_id
 *
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InvitedUser newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InvitedUser newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InvitedUser query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InvitedUser whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InvitedUser whereEmail($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InvitedUser whereExpires($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InvitedUser whereExpiresTz($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InvitedUser whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InvitedUser whereInviteCode($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InvitedUser whereRedeemed($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InvitedUser whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InvitedUser whereUserId($value)
 */
final class InvitedUser extends Model
{
    use ReturnsIntegerIdTrait;
    use ReturnsIntegerUserIdTrait;

    #[Override]
    protected $fillable = ['user_group_id', 'user_id', 'email', 'invite_code', 'expires', 'expires_tz', 'redeemed'];

    /**
     * Route binder. Converts the key in the URL to the specified object (or throw 404).
     */
    public static function routeBinder(self|string $value): self
    {
        if ($value instanceof self) {
            $value = (int) $value->id;
        }
        if (auth()->check()) {
            $attemptId = clamp((int) $value, 0, 2_147_483_646);

            /** @var null|InvitedUser $attempt */
            $attempt   = self::find($attemptId);
            if (null !== $attempt) {
                return $attempt;
            }

            throw new NotFoundHttpException();
        }

        throw new AuthenticationException();
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    #[Override]
    protected function casts(): array
    {
        return ['expires' => SeparateTimezoneCaster::class, 'redeemed' => 'boolean', 'user_id' => 'integer', 'user_group_id' => 'integer'];
    }
}
