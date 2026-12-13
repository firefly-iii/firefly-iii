<?php

/**
 * Bill.php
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
use FireflyIII\Handlers\Observer\BillObserver;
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
use Illuminate\Database\Eloquent\Relations\MorphToMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Override;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

/**
 * @property Carbon                              $date
 * @property null|Carbon                         $end_date
 * @property null|Carbon                         $extension_date
 * @property User                                $user
 * @property TransactionCurrency                 $transactionCurrency
 * @property string                              $amount_min
 * @property string                              $amount_max
 * @property int                                 $id
 * @property null|\Illuminate\Support\Carbon     $created_at
 * @property null|\Illuminate\Support\Carbon     $updated_at
 * @property null|\Illuminate\Support\Carbon     $deleted_at
 * @property int                                 $user_id
 * @property int                                 $user_group_id
 * @property int                                 $transaction_currency_id
 * @property string                              $name
 * @property string                              $match
 * @property null|string                         $date_tz
 * @property null|string                         $end_date_tz
 * @property null|string                         $extension_date_tz
 * @property string                              $repeat_freq
 * @property int                                 $skip
 * @property bool                                $automatch
 * @property bool                                $active
 * @property bool                                $name_encrypted
 * @property bool                                $match_encrypted
 * @property int                                 $order
 * @property null|string                         $native_amount_min
 * @property null|string                         $native_amount_max
 * @property Collection<int, Attachment>         $attachments
 * @property null|int                            $attachments_count
 * @property Collection<int, Note>               $notes
 * @property null|int                            $notes_count
 * @property Collection<int, ObjectGroup>        $objectGroups
 * @property null|int                            $object_groups_count
 * @property Collection<int, TransactionJournal> $transactionJournals
 * @property null|int                            $transaction_journals_count
 *
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Bill newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Bill newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Bill onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Bill query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Bill whereActive($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Bill whereAmountMax($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Bill whereAmountMin($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Bill whereAutomatch($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Bill whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Bill whereDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Bill whereDateTz($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Bill whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Bill whereEndDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Bill whereEndDateTz($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Bill whereExtensionDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Bill whereExtensionDateTz($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Bill whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Bill whereMatch($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Bill whereMatchEncrypted($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Bill whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Bill whereNameEncrypted($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Bill whereNativeAmountMax($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Bill whereNativeAmountMin($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Bill whereOrder($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Bill whereRepeatFreq($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Bill whereSkip($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Bill whereTransactionCurrencyId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Bill whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Bill whereUserGroupId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Bill whereUserId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Bill withTrashed(bool $withTrashed = true)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Bill withoutTrashed()
 */
#[ObservedBy([BillObserver::class])]
final class Bill extends Model
{
    use ReturnsIntegerIdTrait;
    use ReturnsIntegerUserIdTrait;
    use SoftDeletes;

    #[Override]
    protected $fillable = [
        'name',
        'match',
        'amount_min',
        'user_id',
        'user_group_id',
        'amount_max',
        'date',
        'date_tz',
        'repeat_freq',
        'skip',
        'automatch',
        'active',
        'transaction_currency_id',
        'end_date',
        'extension_date',
        'end_date_tz',
        'extension_date_tz',
        'native_amount_min',
        'native_amount_max',
    ];

    #[Override]
    protected $hidden   = ['amount_min_encrypted', 'amount_max_encrypted', 'name_encrypted', 'match_encrypted'];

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
            $billId = clamp((int) $value, 0, 2_147_483_646);

            /** @var User $user */
            $user   = auth()->user();

            /** @var null|Bill $bill */
            $bill   = $user->bills()->find($billId);
            if (null !== $bill) {
                return $bill;
            }

            throw new NotFoundHttpException();
        }

        throw new AuthenticationException();
    }

    /**
     * Get the max amount
     */
    public function amountMax(): Attribute
    {
        return Attribute::make(get: static fn ($value): string => (string) $value);
    }

    /**
     * Get the min amount
     */
    public function amountMin(): Attribute
    {
        return Attribute::make(get: static fn ($value): string => (string) $value);
    }

    public function attachments(): MorphMany
    {
        return $this->morphMany(Attachment::class, 'attachable');
    }

    /**
     * Get all of the notes.
     */
    public function notes(): MorphMany
    {
        return $this->morphMany(Note::class, 'noteable');
    }

    /**
     * Get all the tags for the post.
     */
    public function objectGroups(): MorphToMany
    {
        return $this->morphToMany(ObjectGroup::class, 'object_groupable');
    }

    public function order(): Attribute
    {
        return Attribute::make(get: static fn ($value): int => (int) $value);
    }

    /**
     * @param mixed $value
     */
    public function setAmountMaxAttribute($value): void
    {
        $this->attributes['amount_max'] = (string) $value;
    }

    /**
     * @param mixed $value
     */
    public function setAmountMinAttribute($value): void
    {
        $this->attributes['amount_min'] = (string) $value;
    }

    /**
     * Get the skip
     */
    public function skip(): Attribute
    {
        return Attribute::make(get: static fn ($value): int => (int) $value);
    }

    public function transactionCurrency(): BelongsTo
    {
        return $this->belongsTo(TransactionCurrency::class);
    }

    public function transactionCurrencyId(): Attribute
    {
        return Attribute::make(get: static fn ($value): int => (int) $value);
    }

    public function transactionJournals(): HasMany
    {
        return $this->hasMany(TransactionJournal::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    #[Override]
    protected function casts(): array
    {
        return [
            'created_at'        => 'datetime',
            'updated_at'        => 'datetime',
            'deleted_at'        => 'datetime',
            'date'              => SeparateTimezoneCaster::class,
            'end_date'          => SeparateTimezoneCaster::class,
            'extension_date'    => SeparateTimezoneCaster::class,
            'skip'              => 'int',
            'automatch'         => 'boolean',
            'active'            => 'boolean',
            'name_encrypted'    => 'boolean',
            'match_encrypted'   => 'boolean',
            'amount_min'        => 'string',
            'amount_max'        => 'string',
            'native_amount_min' => 'string',
            'native_amount_max' => 'string',
        ];
    }
}
