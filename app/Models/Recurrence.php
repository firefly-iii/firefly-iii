<?php

/**
 * Recurrence.php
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
use FireflyIII\Casts\SeparateTimezoneCaster;
use FireflyIII\Handlers\Observer\DeletedRecurrenceObserver;
use FireflyIII\Support\Models\ReturnsIntegerIdTrait;
use FireflyIII\Support\Models\ReturnsIntegerUserIdTrait;
use FireflyIII\User;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Override;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

/**
 * @property null|Carbon                            $first_date
 * @property null|Carbon                            $latest_date
 * @property null|Carbon                            $repeat_until
 * @property User                                   $user
 * @property int                                    $id
 * @property null|\Illuminate\Support\Carbon        $created_at
 * @property null|\Illuminate\Support\Carbon        $updated_at
 * @property null|\Illuminate\Support\Carbon        $deleted_at
 * @property int                                    $user_id
 * @property int                                    $user_group_id
 * @property int                                    $transaction_type_id
 * @property string                                 $title
 * @property string                                 $description
 * @property null|string                            $first_date_tz
 * @property null|string                            $repeat_until_tz
 * @property null|string                            $latest_date_tz
 * @property int                                    $repetitions
 * @property bool                                   $apply_rules
 * @property bool                                   $active
 * @property Collection<int, Attachment>            $attachments
 * @property null|int                               $attachments_count
 * @property Collection<int, Note>                  $notes
 * @property null|int                               $notes_count
 * @property Collection<int, RecurrenceMeta>        $recurrenceMeta
 * @property null|int                               $recurrence_meta_count
 * @property Collection<int, RecurrenceRepetition>  $recurrenceRepetitions
 * @property null|int                               $recurrence_repetitions_count
 * @property Collection<int, RecurrenceTransaction> $recurrenceTransactions
 * @property null|int                               $recurrence_transactions_count
 * @property null|TransactionCurrency               $transactionCurrency
 * @property null|TransactionType                   $transactionType
 *
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Recurrence newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Recurrence newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Recurrence onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Recurrence query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Recurrence whereActive($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Recurrence whereApplyRules($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Recurrence whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Recurrence whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Recurrence whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Recurrence whereFirstDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Recurrence whereFirstDateTz($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Recurrence whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Recurrence whereLatestDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Recurrence whereLatestDateTz($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Recurrence whereRepeatUntil($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Recurrence whereRepeatUntilTz($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Recurrence whereRepetitions($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Recurrence whereTitle($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Recurrence whereTransactionTypeId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Recurrence whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Recurrence whereUserGroupId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Recurrence whereUserId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Recurrence withTrashed(bool $withTrashed = true)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Recurrence withoutTrashed()
 */
#[ObservedBy([DeletedRecurrenceObserver::class])]
final class Recurrence extends Model
{
    use ReturnsIntegerIdTrait;
    use ReturnsIntegerUserIdTrait;
    use SoftDeletes;

    #[Override]
    protected $fillable = [
        'user_id',
        'user_group_id',
        'transaction_type_id',
        'title',
        'description',
        'first_date',
        'first_date_tz',
        'repeat_until',
        'repeat_until_tz',
        'latest_date',
        'latest_date_tz',
        'repetitions',
        'apply_rules',
        'active',
    ];

    #[Override]
    protected $table    = 'recurrences';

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
            $recurrenceId = clamp((int) $value, 0, 2_147_483_646);

            /** @var User $user */
            $user         = auth()->user();

            /** @var null|Recurrence $recurrence */
            $recurrence   = $user->recurrences()->find($recurrenceId);
            if (null !== $recurrence) {
                return $recurrence;
            }

            throw new NotFoundHttpException();
        }

        throw new AuthenticationException();
    }

    public function attachments(): MorphMany
    {
        return $this->morphMany(Attachment::class, 'attachable');
    }

    /**
     * Get all the notes.
     */
    public function notes(): MorphMany
    {
        return $this->morphMany(Note::class, 'noteable');
    }

    public function recurrenceMeta(): HasMany
    {
        return $this->hasMany(RecurrenceMeta::class);
    }

    public function recurrenceRepetitions(): HasMany
    {
        return $this->hasMany(RecurrenceRepetition::class);
    }

    public function recurrenceTransactions(): HasMany
    {
        return $this->hasMany(RecurrenceTransaction::class);
    }

    public function transactionCurrency(): BelongsTo
    {
        return $this->belongsTo(TransactionCurrency::class);
    }

    public function transactionType(): BelongsTo
    {
        return $this->belongsTo(TransactionType::class);
    }

    public function transactionTypeId(): Attribute
    {
        return Attribute::make(get: static fn ($value): int => (int) $value);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    #[Override]
    protected function casts(): array
    {
        return [
            'created_at'    => 'datetime',
            'updated_at'    => 'datetime',
            'deleted_at'    => 'datetime',
            'title'         => 'string',
            'id'            => 'int',
            'description'   => 'string',
            'first_date'    => SeparateTimezoneCaster::class,
            'repeat_until'  => SeparateTimezoneCaster::class,
            'latest_date'   => SeparateTimezoneCaster::class,
            'repetitions'   => 'int',
            'active'        => 'bool',
            'apply_rules'   => 'bool',
            'user_id'       => 'integer',
            'user_group_id' => 'integer',
        ];
    }
}
