<?php

/**
 * Account.php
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

use FireflyIII\Enums\AccountTypeEnum;
use FireflyIII\Handlers\Observer\DeletedAccountObserver;
use FireflyIII\Support\Models\ReturnsIntegerIdTrait;
use FireflyIII\Support\Models\ReturnsIntegerUserIdTrait;
use FireflyIII\User;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder as EloquentBuilder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\Relations\MorphToMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;
use Override;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

/**
 * @property AccountType                      $accountType
 * @property User                             $user
 * @property UserGroup                        $userGroup
 * @property int                              $id
 * @property null|Carbon                      $created_at
 * @property null|Carbon                      $updated_at
 * @property null|Carbon                      $deleted_at
 * @property int                              $user_id
 * @property int                              $user_group_id
 * @property int                              $account_type_id
 * @property string                           $name
 * @property string                           $virtual_balance
 * @property null|string                      $iban
 * @property bool                             $active
 * @property bool                             $encrypted
 * @property int                              $order
 * @property null|string                      $native_virtual_balance
 * @property int                              $account_id
 * @property Collection<int, AccountMeta>     $accountMeta
 * @property null|int                         $account_meta_count
 * @property mixed                            $account_number
 * @property Collection<int, Attachment>      $attachments
 * @property null|int                         $attachments_count
 * @property mixed                            $edit_name
 * @property Collection<int, Location>        $locations
 * @property null|int                         $locations_count
 * @property Collection<int, Note>            $notes
 * @property null|int                         $notes_count
 * @property Collection<int, ObjectGroup>     $objectGroups
 * @property null|int                         $object_groups_count
 * @property Collection<int, PiggyBank>       $piggyBanks
 * @property null|int                         $piggy_banks_count
 * @property Collection<int, PeriodStatistic> $primaryPeriodStatistics
 * @property null|int                         $primary_period_statistics_count
 * @property Collection<int, Transaction>     $transactions
 * @property null|int                         $transactions_count
 *
 * @method static Account|EloquentBuilder<static>    accountTypeIn(array $types)
 * @method static \Database\Factories\AccountFactory factory($count = null, $state = [])
 * @method static Account|EloquentBuilder<static>    newModelQuery()
 * @method static Account|EloquentBuilder<static>    newQuery()
 * @method static Account|EloquentBuilder<static>    onlyTrashed()
 * @method static Account|EloquentBuilder<static>    query()
 * @method static Account|EloquentBuilder<static>    whereAccountTypeId($value)
 * @method static Account|EloquentBuilder<static>    whereActive($value)
 * @method static Account|EloquentBuilder<static>    whereCreatedAt($value)
 * @method static Account|EloquentBuilder<static>    whereDeletedAt($value)
 * @method static Account|EloquentBuilder<static>    whereEncrypted($value)
 * @method static Account|EloquentBuilder<static>    whereIban($value)
 * @method static Account|EloquentBuilder<static>    whereId($value)
 * @method static Account|EloquentBuilder<static>    whereName($value)
 * @method static Account|EloquentBuilder<static>    whereNativeVirtualBalance($value)
 * @method static Account|EloquentBuilder<static>    whereOrder($value)
 * @method static Account|EloquentBuilder<static>    whereUpdatedAt($value)
 * @method static Account|EloquentBuilder<static>    whereUserGroupId($value)
 * @method static Account|EloquentBuilder<static>    whereUserId($value)
 * @method static Account|EloquentBuilder<static>    whereVirtualBalance($value)
 * @method static Account|EloquentBuilder<static>    withTrashed(bool $withTrashed = true)
 * @method static Account|EloquentBuilder<static>    withoutTrashed()
 */
#[ObservedBy([DeletedAccountObserver::class])]
final class Account extends Model
{
    use HasFactory;
    use ReturnsIntegerIdTrait;
    use ReturnsIntegerUserIdTrait;
    use SoftDeletes;

    #[Override]
    protected $fillable              = ['user_id', 'user_group_id', 'account_type_id', 'name', 'active', 'virtual_balance', 'iban', 'native_virtual_balance', 'order'];

    #[Override]
    protected $hidden                = ['encrypted'];
    private bool $joinedAccountTypes = false;

    /**
     * Route binder. Converts the key in the URL to the specified object (or throw 404).
     *
     * @throws AuthenticationException
     * @throws NotFoundHttpException
     */
    public static function routeBinder(self|string $value): self
    {
        if ($value instanceof self) {
            $value = (int) $value->id;
        }
        if (auth()->check()) {
            $accountId = clamp((int) $value, 0, 2_147_483_646);

            /** @var User $user */
            $user      = auth()->user();

            /** @var null|Account $account */
            $account   = $user->accounts()->with(['accountType'])->find($accountId);
            if (null !== $account) {
                return $account;
            }

            throw new NotFoundHttpException();
        }

        throw new AuthenticationException();
    }

    public function accountId(): Attribute
    {
        return Attribute::make(get: static fn ($value): int => (int) $value);
    }

    public function accountMeta(): HasMany
    {
        return $this->hasMany(AccountMeta::class);
    }

    /**
     * Get the account number.
     */
    public function accountNumber(): Attribute
    {
        return Attribute::make(get: function () {
            /** @var null|AccountMeta $metaValue */
            $metaValue = $this->accountMeta()->where('name', 'account_number')->first();

            return null !== $metaValue ? $metaValue->data : '';
        });
    }

    public function accountType(): BelongsTo
    {
        return $this->belongsTo(AccountType::class);
    }

    /**
     * Get the user ID
     */
    public function accountTypeId(): Attribute
    {
        return Attribute::make(get: static fn ($value): int => (int) $value);
    }

    #[Scope]
    public function accountTypeIn(EloquentBuilder $query, array $types): void
    {
        if (false === $this->joinedAccountTypes) {
            $query->leftJoin('account_types', 'account_types.id', '=', 'accounts.account_type_id');
            $this->joinedAccountTypes = true;
        }
        $query->whereIn('account_types.type', $types);
    }

    public function attachments(): MorphMany
    {
        return $this->morphMany(Attachment::class, 'attachable');
    }

    #[Override]
    public function casts(): array
    {
        return [
            'created_at'             => 'datetime',
            'updated_at'             => 'datetime',
            'user_id'                => 'integer',
            'user_group_id'          => 'integer',
            'deleted_at'             => 'datetime',
            'active'                 => 'boolean',
            'encrypted'              => 'boolean',
            'virtual_balance'        => 'string',
            'native_virtual_balance' => 'string',
        ];
    }

    public function editName(): Attribute
    {
        return Attribute::make(get: function () {
            $name = $this->name;
            if (AccountTypeEnum::CASH->value === $this->accountType->type) {
                return '';
            }

            return $name;
        });
    }

    public function iban(): Attribute
    {
        return Attribute::make(get: static fn ($value): ?string => null === $value ? null : trim(str_replace(' ', '', (string) $value)));
    }

    public function locations(): MorphMany
    {
        return $this->morphMany(Location::class, 'locatable');
    }

    /**
     * Get all the notes.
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

    public function piggyBanks(): BelongsToMany
    {
        return $this->belongsToMany(PiggyBank::class);
    }

    public function primaryPeriodStatistics(): MorphMany
    {
        return $this->morphMany(PeriodStatistic::class, 'primary_statable');
    }

    public function setVirtualBalanceAttribute(mixed $value): void
    {
        $value                               = (string) $value;
        if ('' === $value) {
            $value = null;
        }
        $this->attributes['virtual_balance'] = $value;
    }

    public function transactions(): HasMany
    {
        return $this->hasMany(Transaction::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function userGroup(): BelongsTo
    {
        return $this->belongsTo(UserGroup::class);
    }

    /**
     * Get the virtual balance
     */
    public function virtualBalance(): Attribute
    {
        return Attribute::make(get: static fn ($value): string => (string) $value);
    }
}
