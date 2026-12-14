<?php

/**
 * LinkType.php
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
use Illuminate\Auth\AuthenticationException;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;
use Override;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

/**
 * @property int                                     $id
 * @property null|Carbon                             $created_at
 * @property null|Carbon                             $updated_at
 * @property null|Carbon                             $deleted_at
 * @property string                                  $name
 * @property string                                  $outward
 * @property string                                  $inward
 * @property bool                                    $editable
 * @property Collection<int, TransactionJournalLink> $transactionJournalLinks
 * @property null|int                                $transaction_journal_links_count
 *
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LinkType newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LinkType newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LinkType onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LinkType query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LinkType whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LinkType whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LinkType whereEditable($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LinkType whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LinkType whereInward($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LinkType whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LinkType whereOutward($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LinkType whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LinkType withTrashed(bool $withTrashed = true)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LinkType withoutTrashed()
 */
final class LinkType extends Model
{
    use ReturnsIntegerIdTrait;
    use SoftDeletes;

    #[Override]
    protected $fillable = ['name', 'inward', 'outward', 'editable'];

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
            $linkTypeId = clamp((int) $value, 0, 2_147_483_646);
            $linkType   = self::find($linkTypeId);
            if (null !== $linkType) {
                return $linkType;
            }

            throw new NotFoundHttpException();
        }

        throw new AuthenticationException();
    }

    public function transactionJournalLinks(): HasMany
    {
        return $this->hasMany(TransactionJournalLink::class);
    }

    #[Override]
    protected function casts(): array
    {
        return ['created_at' => 'datetime', 'updated_at' => 'datetime', 'deleted_at' => 'datetime', 'editable' => 'boolean'];
    }
}
