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
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AuditLogEntry newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AuditLogEntry newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AuditLogEntry onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AuditLogEntry query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AuditLogEntry whereAction($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AuditLogEntry whereAfter($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AuditLogEntry whereAuditableId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AuditLogEntry whereAuditableType($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AuditLogEntry whereBefore($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AuditLogEntry whereChangerId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AuditLogEntry whereChangerType($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AuditLogEntry whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AuditLogEntry whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AuditLogEntry whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AuditLogEntry whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AuditLogEntry withTrashed(bool $withTrashed = true)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AuditLogEntry withoutTrashed()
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
