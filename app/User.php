<?php

/**
 * User.php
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

namespace FireflyIII;

use Deprecated;
use Exception;
use FireflyIII\Enums\UserRoleEnum;
use FireflyIII\Events\Security\User\UserRequestedNewPassword;
use FireflyIII\Exceptions\FireflyException;
use FireflyIII\Models\Account;
use FireflyIII\Models\Attachment;
use FireflyIII\Models\AvailableBudget;
use FireflyIII\Models\Bill;
use FireflyIII\Models\Budget;
use FireflyIII\Models\Category;
use FireflyIII\Models\CurrencyExchangeRate;
use FireflyIII\Models\GroupMembership;
use FireflyIII\Models\ObjectGroup;
use FireflyIII\Models\PiggyBank;
use FireflyIII\Models\Preference;
use FireflyIII\Models\Recurrence;
use FireflyIII\Models\Role;
use FireflyIII\Models\Rule;
use FireflyIII\Models\RuleGroup;
use FireflyIII\Models\Tag;
use FireflyIII\Models\Transaction;
use FireflyIII\Models\TransactionCurrency;
use FireflyIII\Models\TransactionGroup;
use FireflyIII\Models\TransactionJournal;
use FireflyIII\Models\UserGroup;
use FireflyIII\Models\UserRole;
use FireflyIII\Models\Webhook;
use FireflyIII\Notifications\Admin\UserRegistration;
use FireflyIII\Notifications\Admin\VersionCheckResult;
use FireflyIII\Support\Facades\AppConfiguration;
use FireflyIII\Support\Facades\Preferences;
use FireflyIII\Support\Models\ReturnsIntegerIdTrait;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\DatabaseNotification;
use Illuminate\Notifications\DatabaseNotificationCollection;
use Illuminate\Notifications\Notifiable;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Request;
use Illuminate\Support\Str;
use Laravel\Passport\Client;
use Laravel\Passport\Contracts\OAuthenticatable;
use Laravel\Passport\HasApiTokens;
use Laravel\Passport\Token;
use NotificationChannels\Pushover\PushoverReceiver;
use Override;
use SensitiveParameter;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

/**
 * @property null|UserGroup                                                      $userGroup
 * @property bool                                                                $blocked
 * @property int                                                                 $id
 * @property null|string                                                         $objectguid
 * @property null|Carbon                                                         $created_at
 * @property null|Carbon                                                         $updated_at
 * @property string                                                              $email
 * @property string                                                              $password
 * @property null|string                                                         $remember_token
 * @property null|string                                                         $reset
 * @property null|string                                                         $blocked_code
 * @property null|string                                                         $mfa_secret
 * @property null|string                                                         $domain
 * @property null|int                                                            $user_group_id
 * @property \Illuminate\Database\Eloquent\Collection<int, Account>              $accounts
 * @property null|int                                                            $accounts_count
 * @property \Illuminate\Database\Eloquent\Collection<int, Attachment>           $attachments
 * @property null|int                                                            $attachments_count
 * @property \Illuminate\Database\Eloquent\Collection<int, AvailableBudget>      $availableBudgets
 * @property null|int                                                            $available_budgets_count
 * @property \Illuminate\Database\Eloquent\Collection<int, Bill>                 $bills
 * @property null|int                                                            $bills_count
 * @property \Illuminate\Database\Eloquent\Collection<int, Budget>               $budgets
 * @property null|int                                                            $budgets_count
 * @property \Illuminate\Database\Eloquent\Collection<int, Category>             $categories
 * @property null|int                                                            $categories_count
 * @property \Illuminate\Database\Eloquent\Collection<int, Client>               $clients
 * @property null|int                                                            $clients_count
 * @property \Illuminate\Database\Eloquent\Collection<int, TransactionCurrency>  $currencies
 * @property null|int                                                            $currencies_count
 * @property \Illuminate\Database\Eloquent\Collection<int, CurrencyExchangeRate> $currencyExchangeRates
 * @property null|int                                                            $currency_exchange_rates_count
 * @property \Illuminate\Database\Eloquent\Collection<int, GroupMembership>      $groupMemberships
 * @property null|int                                                            $group_memberships_count
 * @property DatabaseNotificationCollection<int, DatabaseNotification>           $notifications
 * @property null|int                                                            $notifications_count
 * @property \Illuminate\Database\Eloquent\Collection<int, Client>               $oauthApps
 * @property null|int                                                            $oauth_apps_count
 * @property \Illuminate\Database\Eloquent\Collection<int, ObjectGroup>          $objectGroups
 * @property null|int                                                            $object_groups_count
 * @property \Illuminate\Database\Eloquent\Collection<int, PiggyBank>            $piggyBanks
 * @property null|int                                                            $piggy_banks_count
 * @property \Illuminate\Database\Eloquent\Collection<int, Preference>           $preferences
 * @property null|int                                                            $preferences_count
 * @property \Illuminate\Database\Eloquent\Collection<int, Recurrence>           $recurrences
 * @property null|int                                                            $recurrences_count
 * @property \Illuminate\Database\Eloquent\Collection<int, Role>                 $roles
 * @property null|int                                                            $roles_count
 * @property \Illuminate\Database\Eloquent\Collection<int, RuleGroup>            $ruleGroups
 * @property null|int                                                            $rule_groups_count
 * @property \Illuminate\Database\Eloquent\Collection<int, Rule>                 $rules
 * @property null|int                                                            $rules_count
 * @property \Illuminate\Database\Eloquent\Collection<int, Tag>                  $tags
 * @property null|int                                                            $tags_count
 * @property \Illuminate\Database\Eloquent\Collection<int, Token>                $tokens
 * @property null|int                                                            $tokens_count
 * @property \Illuminate\Database\Eloquent\Collection<int, TransactionGroup>     $transactionGroups
 * @property null|int                                                            $transaction_groups_count
 * @property \Illuminate\Database\Eloquent\Collection<int, TransactionJournal>   $transactionJournals
 * @property null|int                                                            $transaction_journals_count
 * @property \Illuminate\Database\Eloquent\Collection<int, Transaction>          $transactions
 * @property null|int                                                            $transactions_count
 * @property \Illuminate\Database\Eloquent\Collection<int, Webhook>              $webhooks
 * @property null|int                                                            $webhooks_count
 *
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereBlocked($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereBlockedCode($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereDomain($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereEmail($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereMfaSecret($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereObjectguid($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User wherePassword($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereRememberToken($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereReset($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereUserGroupId($value)
 */
final class User extends Authenticatable implements OAuthenticatable
{
    use HasApiTokens;
    use Notifiable;
    use ReturnsIntegerIdTrait;

    #[Override]
    protected $fillable = ['email', 'password', 'blocked', 'blocked_code', 'user_group_id'];
    #[Override]
    protected $hidden   = ['password', 'remember_token', 'mfa_secret', 'reset'];
    #[Override]
    protected $table    = 'users';

    /**
     * @throws NotFoundHttpException
     */
    public static function routeBinder(self|string $value): self
    {
        if ($value instanceof self) {
            $value = (int) $value->id;
        }
        if (auth()->check()) {
            $userId = (int) $value;
            $user   = self::find($userId);
            if (null !== $user) {
                return $user;
            }

            throw new NotFoundHttpException();
        }

        throw new NotFoundHttpException();
    }

    public function accounts(): HasMany
    {
        return $this->hasMany(Account::class);
    }

    /**
     * Link to attachments
     */
    public function attachments(): HasMany
    {
        return $this->hasMany(Attachment::class);
    }

    /**
     * Link to available budgets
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
     * Link to categories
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
        return $this->belongsToMany(TransactionCurrency::class)->withTimestamps()->withPivot('user_default');
    }

    /**
     * Link to currency exchange rates
     */
    public function currencyExchangeRates(): HasMany
    {
        return $this->hasMany(CurrencyExchangeRate::class);
    }

    /**
     * Generates access token.
     *
     * @throws Exception
     */
    public function generateAccessToken(): string
    {
        $bytes = random_bytes(16);

        return bin2hex($bytes);
    }

    /**
     * A safe method that returns the user's current administration ID (group ID).
     *
     * @throws FireflyException
     */
    public function getAdministrationId(): int
    {
        $groupId = (int) $this->user_group_id;
        if (0 === $groupId) {
            throw new FireflyException('User has no administration ID.');
        }

        return $groupId;
    }

    /**
     * Get the models LDAP domain.
     *
     * @return string
     */
    #[Deprecated]
    public function getLdapDomain()
    {
        return $this->{$this->getLdapDomainColumn()};
    }

    /**
     * Get the database column name of the domain.
     */
    #[Deprecated]
    public function getLdapDomainColumn(): string
    {
        return 'domain';
    }

    /**
     * Get the models LDAP GUID.
     *
     * @return string
     */
    #[Deprecated]
    public function getLdapGuid()
    {
        return $this->{$this->getLdapGuidColumn()};
    }

    /**
     * Get the models LDAP GUID database column name.
     */
    #[Deprecated]
    public function getLdapGuidColumn(): string
    {
        return 'objectguid';
    }

    public function groupMemberships(): HasMany
    {
        return $this->hasMany(GroupMembership::class)->with(['userGroup', 'userRole']);
    }

    /**
     * This method refers to the "global" role a user can have, outside of any group they may be part of.
     */
    public function hasRole(string $role): bool
    {
        return 1 === $this->roles()->where('name', $role)->count();
    }

    /**
     * Does the user have role X in group Y, or is the user the group owner of has full rights to the group?
     *
     * If $allowOverride is set to true, then the roles FULL or OWNER will also be checked,
     * which means that in most cases the user DOES have access, regardless of the original role submitted in $role.
     */
    public function hasRoleInGroupOrOwner(UserGroup $userGroup, UserRoleEnum $role): bool
    {
        $roles = [$role->value, UserRoleEnum::OWNER->value, UserRoleEnum::FULL->value];

        return $this->hasAnyRoleInGroup($userGroup, $roles);
    }

    /**
     * Does the user have role X in group Y?
     */
    public function hasSpecificRoleInGroup(UserGroup $userGroup, UserRoleEnum $role): bool
    {
        return $this->hasAnyRoleInGroup($userGroup, [$role]);
    }

    /**
     * Link to object groups.
     */
    public function objectGroups(): HasMany
    {
        return $this->hasMany(ObjectGroup::class);
    }

    /**
     * Link to piggy banks.
     */
    public function piggyBanks(): HasManyThrough
    {
        return $this->hasManyThrough(PiggyBank::class, Account::class);
    }

    /**
     * Link to preferences.
     */
    public function preferences(): HasMany
    {
        return $this->hasMany(Preference::class);
    }

    /**
     * Link to recurring transactions.
     */
    public function recurrences(): HasMany
    {
        return $this->hasMany(Recurrence::class);
    }

    /**
     * Link to roles.
     */
    public function roles(): BelongsToMany
    {
        return $this->belongsToMany(Role::class);
    }

    /**
     * Get the notification routing information for the given driver.
     *
     * @param string            $driver
     * @param null|Notification $notification
     *
     * @return mixed
     */
    public function routeNotificationFor($driver, $notification = null)
    {
        $method = 'routeNotificationFor'.Str::studly($driver);
        if (method_exists($this, $method)) {
            return $this->{$method}($notification);
        }
        $email  = $this->email;
        // see if user has alternative email address:
        $pref   = Preferences::getForUser($this, 'remote_guard_alt_email');
        if (null !== $pref) {
            $email = $pref->data;
        }
        // if user is demo user, send to owner:
        if ($this->hasRole('demo')) {
            $email = config('firefly.site_owner');
        }

        return match ($driver) {
            'mail'  => $email,
            default => null,
        };
    }

    public function routeNotificationForPushover(): PushoverReceiver
    {
        $appToken  = (string) Preferences::getEncrypted('pushover_app_token', '')->data;
        $userToken = (string) Preferences::getEncrypted('pushover_user_token', '')->data;

        return PushoverReceiver::withUserKey($userToken)->withApplicationToken($appToken);
    }

    /**
     * Route notifications for the Slack channel.
     */
    public function routeNotificationForSlack(Notification $notification): string
    {
        // this check does not validate if the user is owner, Should be done by notification itself.
        $res  = AppConfiguration::getEncrypted('slack_webhook_url', '')->data;
        if (is_array($res)) {
            $res = '';
        }
        $res  = (string) $res;

        if (property_exists($notification, 'type') && 'owner' === $notification->type) {
            return $res;
        }

        // not the best way to do this, but alas.
        if ($notification instanceof UserRegistration) {
            return $res;
        }
        if ($notification instanceof VersionCheckResult) {
            return $res;
        }
        $pref = Preferences::getEncryptedForUser($this, 'slack_webhook_url', '')->data;
        if (is_array($pref)) {
            return '';
        }

        return (string) $pref;
    }

    /**
     * Link to rule groups.
     */
    public function ruleGroups(): HasMany
    {
        return $this->hasMany(RuleGroup::class);
    }

    // start LDAP related code

    /**
     * Link to rules.
     */
    public function rules(): HasMany
    {
        return $this->hasMany(Rule::class);
    }

    /**
     * Send the password reset notification.
     *
     * @param string $token
     */
    #[Override]
    public function sendPasswordResetNotification(#[SensitiveParameter] $token): void
    {
        $ipAddress = Request::ip();

        event(new UserRequestedNewPassword($this, $token, $ipAddress));
    }

    /**
     * Set the models LDAP domain.
     *
     * @param string $domain
     */
    #[Deprecated]
    public function setLdapDomain($domain): void
    {
        $this->{$this->getLdapDomainColumn()} = $domain;
    }

    /**
     * Set the models LDAP GUID.
     *
     * @param string $guid
     */
    #[Deprecated]
    public function setLdapGuid($guid): void
    {
        $this->{$this->getLdapGuidColumn()} = $guid;
    }

    /**
     * Link to tags.
     */
    public function tags(): HasMany
    {
        return $this->hasMany(Tag::class);
    }

    /**
     * Link to transaction groups.
     */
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

    /**
     * Link to transactions.
     */
    public function transactions(): HasManyThrough
    {
        return $this->hasManyThrough(Transaction::class, TransactionJournal::class);
    }

    public function userGroup(): BelongsTo
    {
        return $this->belongsTo(UserGroup::class);
    }

    /**
     * Link to webhooks
     */
    public function webhooks(): HasMany
    {
        return $this->hasMany(Webhook::class);
    }

    #[Override]
    protected function casts(): array
    {
        return ['created_at' => 'datetime', 'updated_at' => 'datetime', 'blocked' => 'boolean'];
    }

    /**
     * Does the user have role X, Y or Z in group A?
     */
    private function hasAnyRoleInGroup(UserGroup $userGroup, array $roles): bool
    {
        Log::debug(sprintf('in hasAnyRoleInGroup(%s)', implode(', ', $roles)));

        /** @var Collection $dbRoles */
        $dbRoles          = UserRole::query()->whereIn('title', $roles)->get();
        if (0 === $dbRoles->count()) {
            Log::error(sprintf('Could not find role(s): %s. Probably migration mishap.', implode(', ', $roles)));

            return false;
        }
        $dbRolesIds       = $dbRoles->pluck('id')->toArray();
        $dbRolesTitles    = $dbRoles->pluck('title')->toArray();

        $groupMemberships = $this->groupMemberships()->whereIn('user_role_id', $dbRolesIds)->where('user_group_id', $userGroup->id)->get();
        if (0 === $groupMemberships->count()) {
            Log::error(sprintf('User #%d "%s" does not have roles %s in user group #%d "%s"', $this->id, $this->email, implode(', ', $roles), $userGroup->id, $userGroup->title));

            return false;
        }
        foreach ($groupMemberships as $membership) {
            Log::debug(sprintf('User #%d "%s" has role "%s" in user group #%d "%s"', $this->id, $this->email, $membership->userRole->title, $userGroup->id, $userGroup->title));
            if (in_array($membership->userRole->title, $dbRolesTitles, strict: true)) {
                Log::debug(sprintf('Return true, found role "%s"', $membership->userRole->title));

                return true;
            }
        }
        Log::error(sprintf('User #%d "%s" does not have roles %s in user group #%d "%s"', $this->id, $this->email, implode(', ', $roles), $userGroup->id, $userGroup->title));

        return false;
    }
}
