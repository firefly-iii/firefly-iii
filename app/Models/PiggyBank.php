<?php

/**
 * PiggyBank.php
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
use FireflyIII\Handlers\Observer\PiggyBankObserver;
use FireflyIII\Support\Models\ReturnsIntegerIdTrait;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\Relations\MorphToMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Override;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

/**
 * @property null|Carbon                          $target_date
 * @property null|Carbon                          $start_date
 * @property TransactionCurrency                  $transactionCurrency
 * @property string                               $target_amount
 * @property int                                  $id
 * @property null|\Illuminate\Support\Carbon      $created_at
 * @property null|\Illuminate\Support\Carbon      $updated_at
 * @property null|\Illuminate\Support\Carbon      $deleted_at
 * @property null|int                             $account_id
 * @property null|int                             $transaction_currency_id
 * @property string                               $name
 * @property null|string                          $start_date_tz
 * @property null|string                          $target_date_tz
 * @property int                                  $order
 * @property bool                                 $active
 * @property bool                                 $encrypted
 * @property null|string                          $native_target_amount
 * @property null|Account                         $account
 * @property Collection<int, Account>             $accounts
 * @property null|int                             $accounts_count
 * @property Collection<int, Attachment>          $attachments
 * @property null|int                             $attachments_count
 * @property Collection<int, Note>                $notes
 * @property null|int                             $notes_count
 * @property Collection<int, ObjectGroup>         $objectGroups
 * @property null|int                             $object_groups_count
 * @property Collection<int, PiggyBankEvent>      $piggyBankEvents
 * @property null|int                             $piggy_bank_events_count
 * @property Collection<int, PiggyBankRepetition> $piggyBankRepetitions
 * @property null|int                             $piggy_bank_repetitions_count
 *
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PiggyBank newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PiggyBank newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PiggyBank onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PiggyBank query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PiggyBank whereAccountId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PiggyBank whereActive($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PiggyBank whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PiggyBank whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PiggyBank whereEncrypted($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PiggyBank whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PiggyBank whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PiggyBank whereNativeTargetAmount($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PiggyBank whereOrder($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PiggyBank whereStartDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PiggyBank whereStartDateTz($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PiggyBank whereTargetAmount($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PiggyBank whereTargetDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PiggyBank whereTargetDateTz($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PiggyBank whereTransactionCurrencyId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PiggyBank whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PiggyBank withTrashed(bool $withTrashed = true)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PiggyBank withoutTrashed()
 */
#[ObservedBy([PiggyBankObserver::class])]
final class PiggyBank extends Model
{
    use ReturnsIntegerIdTrait;
    use SoftDeletes;

    #[Override]
    protected $fillable = [
        'name',
        'order',
        'target_amount',
        'start_date',
        'start_date_tz',
        'target_date',
        'target_date_tz',
        'active',
        'transaction_currency_id',
        'native_target_amount',
    ];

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
            $piggyBankId = clamp((int) $value, 0, 2_147_483_646);
            $piggyBank   = self::where('piggy_banks.id', $piggyBankId)->leftJoin('account_piggy_bank', 'account_piggy_bank.piggy_bank_id', '=', 'piggy_banks.id')->leftJoin('accounts', 'accounts.id', '=', 'account_piggy_bank.account_id')->where('accounts.user_id', auth()->user()->id)->first(['piggy_banks.*']);
            if (null !== $piggyBank) {
                return $piggyBank;
            }

            throw new NotFoundHttpException();
        }

        throw new AuthenticationException();
    }

    public function account(): BelongsTo
    {
        return $this->belongsTo(Account::class);
    }

    public function accountId(): Attribute
    {
        return Attribute::make(get: static fn ($value): int => (int) $value);
    }

    public function accounts(): BelongsToMany
    {
        return $this->belongsToMany(Account::class)->withPivot(['current_amount', 'native_current_amount']);
    }

    public function attachments(): MorphMany
    {
        return $this->morphMany(Attachment::class, 'attachable');
    }

    /**
     * Get all the piggy bank's notes.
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

    public function piggyBankEvents(): HasMany
    {
        return $this->hasMany(PiggyBankEvent::class);
    }

    public function piggyBankRepetitions(): HasMany
    {
        return $this->hasMany(PiggyBankRepetition::class);
    }

    /**
     * @param mixed $value
     */
    public function setTargetAmountAttribute($value): void
    {
        $this->attributes['target_amount'] = (string) $value;
    }

    /**
     * Get the max amount
     */
    public function targetAmount(): Attribute
    {
        return Attribute::make(get: static fn ($value): string => (string) $value);
    }

    public function transactionCurrency(): BelongsTo
    {
        return $this->belongsTo(TransactionCurrency::class);
    }

    #[Override]
    protected function casts(): array
    {
        return [
            'created_at'           => 'datetime',
            'updated_at'           => 'datetime',
            'deleted_at'           => 'datetime',
            'start_date'           => 'date',
            'target_date'          => 'date',
            'order'                => 'int',
            'active'               => 'boolean',
            'encrypted'            => 'boolean',
            'target_amount'        => 'string',
            'native_target_amount' => 'string',
        ];
    }
}
