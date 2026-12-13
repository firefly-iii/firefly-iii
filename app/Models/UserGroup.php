<?php

/*
 * UserGroup.php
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

use FireflyIII\Enums\UserRoleEnum;
use FireflyIII\Support\Models\ReturnsIntegerIdTrait;
use FireflyIII\User;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;
use Override;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

/**
 * @property int $id
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property string|null $deleted_at
 * @property string $title
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \FireflyIII\Models\Account> $accounts
 * @property-read int|null $accounts_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \FireflyIII\Models\Attachment> $attachments
 * @property-read int|null $attachments_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \FireflyIII\Models\AvailableBudget> $availableBudgets
 * @property-read int|null $available_budgets_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \FireflyIII\Models\Bill> $bills
 * @property-read int|null $bills_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \FireflyIII\Models\Budget> $budgets
 * @property-read int|null $budgets_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \FireflyIII\Models\Category> $categories
 * @property-read int|null $categories_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \FireflyIII\Models\TransactionCurrency> $currencies
 * @property-read int|null $currencies_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \FireflyIII\Models\CurrencyExchangeRate> $currencyExchangeRates
 * @property-read int|null $currency_exchange_rates_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \FireflyIII\Models\GroupMembership> $groupMemberships
 * @property-read int|null $group_memberships_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \FireflyIII\Models\ObjectGroup> $objectGroups
 * @property-read int|null $object_groups_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \FireflyIII\Models\PeriodStatistic> $periodStatistics
 * @property-read int|null $period_statistics_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \FireflyIII\Models\PiggyBank> $piggyBanks
 * @property-read int|null $piggy_banks_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \FireflyIII\Models\Recurrence> $recurrences
 * @property-read int|null $recurrences_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \FireflyIII\Models\RuleGroup> $ruleGroups
 * @property-read int|null $rule_groups_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \FireflyIII\Models\Rule> $rules
 * @property-read int|null $rules_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \FireflyIII\Models\Tag> $tags
 * @property-read int|null $tags_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \FireflyIII\Models\TransactionGroup> $transactionGroups
 * @property-read int|null $transaction_groups_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \FireflyIII\Models\TransactionJournal> $transactionJournals
 * @property-read int|null $transaction_journals_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \FireflyIII\Models\Webhook> $webhooks
 * @property-read int|null $webhooks_count
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserGroup newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserGroup newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserGroup query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserGroup whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserGroup whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserGroup whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserGroup whereTitle($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserGroup whereUpdatedAt($value)
 */
final class UserGroup extends Model
{
    use ReturnsIntegerIdTrait;

    #[Override]
    protected $fillable = ['title'];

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

            $userGroupId = clamp((int) $value, 0, 2_147_483_646);

            /** @var User $user */
            $user        = auth()->user();

            /** @var null|UserGroup $userGroup */
            $userGroup   = self::find($userGroupId);
            if (null === $userGroup) {
                throw new NotFoundHttpException();
            }
            // need at least ready only to be aware of the user group's existence,
            // but owner/full role (in the group) or global owner role may overrule this.
            $access      = $user->hasRoleInGroupOrOwner($userGroup, UserRoleEnum::READ_ONLY) || $user->hasRole('owner');
            if ($access) {
                return $userGroup;
            }
        }

        throw new AuthenticationException();
    }

    /**
     * Link to accounts.
     */
    public function accounts(): HasMany
    {
        return $this->hasMany(Account::class);
    }

    /**
     * Link to attachments.
     */
    public function attachments(): HasMany
    {
        return $this->hasMany(Attachment::class);
    }

    /**
     * Link to bills.
     */
    public function availableBudgets(): HasMany
    {
        return $this->hasMany(AvailableBudget::class);
    }

    /**
     * Link to bills.
     */
    public function bills(): HasMany
    {
        return $this->hasMany(Bill::class);
    }

    /**
     * Link to budgets.
     */
    public function budgets(): HasMany
    {
        return $this->hasMany(Budget::class);
    }

    /**
     * Link to categories.
     */
    public function categories(): HasMany
    {
        return $this->hasMany(Category::class);
    }

    /**
     * Link to currencies
     */
    public function currencies(): BelongsToMany
    {
        return $this->belongsToMany(TransactionCurrency::class)->withTimestamps()->withPivot('group_default');
    }

    /**
     * Link to exchange rates.
     */
    public function currencyExchangeRates(): HasMany
    {
        return $this->hasMany(CurrencyExchangeRate::class);
    }

    public function groupMemberships(): HasMany
    {
        return $this->hasMany(GroupMembership::class);
    }

    public function objectGroups(): HasMany
    {
        return $this->hasMany(ObjectGroup::class);
    }

    /**
     * Link to accounts.
     */
    public function periodStatistics(): HasMany
    {
        return $this->hasMany(PeriodStatistic::class);
    }

    /**
     * Link to piggy banks.
     */
    public function piggyBanks(): HasManyThrough
    {
        return $this->hasManyThrough(PiggyBank::class, Account::class);
    }

    public function recurrences(): HasMany
    {
        return $this->hasMany(Recurrence::class);
    }

    public function ruleGroups(): HasMany
    {
        return $this->hasMany(RuleGroup::class);
    }

    public function rules(): HasMany
    {
        return $this->hasMany(Rule::class);
    }

    public function tags(): HasMany
    {
        return $this->hasMany(Tag::class);
    }

    public function transactionGroups(): HasMany
    {
        return $this->hasMany(TransactionGroup::class);
    }

    /**
     * Link to transaction journals.
     */
    public function transactionJournals(): HasMany
    {
        return $this->hasMany(TransactionJournal::class);
    }

    public function webhooks(): HasMany
    {
        return $this->hasMany(Webhook::class);
    }
}
