<?php

/*
 * AuditLogEntry.php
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

use FireflyIII\Support\Models\ReturnsIntegerIdTrait;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;
use Override;

/**
 * @property int                          $id
 * @property null|Carbon                  $created_at
 * @property null|Carbon                  $updated_at
 * @property null|Carbon                  $deleted_at
 * @property int                          $auditable_id
 * @property string                       $auditable_type
 * @property int                          $changer_id
 * @property string                       $changer_type
 * @property string                       $action
 * @property null|array<array-key, mixed> $before
 * @property null|array<array-key, mixed> $after
 * @property Builder|Model                $auditable
 * @property Builder|Model                $changer
 *
 * @method static AuditLogEntry|\Illuminate\Database\Eloquent\Builder<static> newModelQuery()
 * @method static AuditLogEntry|\Illuminate\Database\Eloquent\Builder<static> newQuery()
 * @method static AuditLogEntry|\Illuminate\Database\Eloquent\Builder<static> onlyTrashed()
 * @method static AuditLogEntry|\Illuminate\Database\Eloquent\Builder<static> query()
 * @method static AuditLogEntry|\Illuminate\Database\Eloquent\Builder<static> whereAction($value)
 * @method static AuditLogEntry|\Illuminate\Database\Eloquent\Builder<static> whereAfter($value)
 * @method static AuditLogEntry|\Illuminate\Database\Eloquent\Builder<static> whereAuditableId($value)
 * @method static AuditLogEntry|\Illuminate\Database\Eloquent\Builder<static> whereAuditableType($value)
 * @method static AuditLogEntry|\Illuminate\Database\Eloquent\Builder<static> whereBefore($value)
 * @method static AuditLogEntry|\Illuminate\Database\Eloquent\Builder<static> whereChangerId($value)
 * @method static AuditLogEntry|\Illuminate\Database\Eloquent\Builder<static> whereChangerType($value)
 * @method static AuditLogEntry|\Illuminate\Database\Eloquent\Builder<static> whereCreatedAt($value)
 * @method static AuditLogEntry|\Illuminate\Database\Eloquent\Builder<static> whereDeletedAt($value)
 * @method static AuditLogEntry|\Illuminate\Database\Eloquent\Builder<static> whereId($value)
 * @method static AuditLogEntry|\Illuminate\Database\Eloquent\Builder<static> whereUpdatedAt($value)
 * @method static AuditLogEntry|\Illuminate\Database\Eloquent\Builder<static> withTrashed(bool $withTrashed = true)
 * @method static AuditLogEntry|\Illuminate\Database\Eloquent\Builder<static> withoutTrashed()
 */
final class AuditLogEntry extends Model
{
    use ReturnsIntegerIdTrait;
    use SoftDeletes;

    public function auditable(): MorphTo
    {
        return $this->morphTo();
    }

    public function auditableId(): Attribute
    {
        return Attribute::make(get: static fn ($value): int => (int) $value);
    }

    public function changer(): MorphTo
    {
        return $this->morphTo();
    }

    public function changerId(): Attribute
    {
        return Attribute::make(get: static fn ($value): int => (int) $value);
    }

    #[Override]
    protected function casts(): array
    {
        return ['before' => 'array', 'after' => 'array', 'created_at' => 'datetime', 'updated_at' => 'datetime', 'deleted_at' => 'datetime'];
    }
}
