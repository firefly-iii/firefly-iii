<?php

/**
 * UserRepository.php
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

namespace FireflyIII\Repositories\User;

use Carbon\Carbon;
use Exception;
use FireflyIII\Exceptions\FireflyException;
use FireflyIII\Models\BudgetLimit;
use FireflyIII\Models\GroupMembership;
use FireflyIII\Models\InvitedUser;
use FireflyIII\Models\Role;
use FireflyIII\Models\UserGroup;
use FireflyIII\Support\Facades\Preferences;
use FireflyIII\User;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Database\QueryException;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Override;
use SensitiveParameter;

/**
 * Class UserRepository.
 */
final class UserRepository implements UserRepositoryInterface
{
    #[Override]
    public function all(): Collection
    {
        return User::query()->orderBy('id', 'DESC')->get(['users.*']);
    }

    #[Override]
    public function allAvailable(): Collection
    {
        return User::query()->orderBy('id', 'DESC')->where('users.blocked', false)->get(['users.*']);
    }

    #[Override]
    public function attachRole(User $user, string $role): bool
    {
        $roleObject = Role::query()->where('name', $role)->first();
        if (null === $roleObject) {
            Log::error(sprintf('Could not find role "%s" in attachRole()', $role));

            return false;
        }

        try {
            $user->roles()->attach($roleObject);
        } catch (QueryException $e) {
            // don't care
            Log::error(sprintf('Query exception when giving user a role: %s', $e->getMessage()));
        }

        return true;
    }

    /**
     * This updates the users email address and records some things so it can be confirmed or undone later.
     * The user is blocked until the change is confirmed.
     *
     * @throws Exception
     *
     * @see updateEmail
     */
    #[Override]
    public function changeEmail(User $user, string $newEmail): bool
    {
        $oldEmail           = $user->email;

        // save old email as pref
        Preferences::setForUser($user, 'previous_email_latest', $oldEmail, true);
        Preferences::setForUser($user, 'previous_email_'.Carbon::now()->format('Y-m-d-H-i-s'), $oldEmail, true);

        // set undo and confirm token:
        Preferences::setForUser($user, 'email_change_undo_token', bin2hex(random_bytes(16)), true);
        Preferences::setForUser($user, 'email_change_confirm_token', bin2hex(random_bytes(16)), true);
        // update user

        $user->email        = $newEmail;
        $user->blocked      = true;
        $user->blocked_code = 'email_changed';
        $user->save();

        return true;
    }

    #[Override]
    public function changePassword(User $user, #[SensitiveParameter] string $password): bool
    {
        $user->password = bcrypt($password);
        $user->save();

        return true;
    }

    #[Override]
    public function changeStatus(User $user, bool $isBlocked, string $code): bool
    {
        // change blocked status and code:
        $user->blocked      = $isBlocked;
        $user->blocked_code = $code;
        $user->save();

        return true;
    }

    #[Override]
    public function count(): int
    {
        return $this->all()->count();
    }

    #[Override]
    public function createRole(string $name, string $displayName, string $description): Role
    {
        return Role::create(['name' => $name, 'display_name' => $displayName, 'description' => $description]);
    }

    #[Override]
    public function deleteEmptyGroups(): void
    {
        $groups = UserGroup::get();

        /** @var UserGroup $group */
        foreach ($groups as $group) {
            $count = $group->groupMemberships()->count();
            if (0 === $count) {
                Log::info(sprintf('Deleted empty group #%d ("%s")', $group->id, $group->title));
                $group->delete();
            }
        }
    }

    #[Override]
    public function deleteInvite(InvitedUser $invite): void
    {
        Log::debug(sprintf('Deleting invite #%d', $invite->id));
        $invite->delete();
    }

    public function deleteMFATokens(User $user): void
    {
        DB::table('2fa_tokens')
            ->where('user_id', (int) $user->id)
            ->delete()
        ;
    }

    /**
     * @throws Exception
     */
    #[Override]
    public function destroy(User $user): bool
    {
        Log::debug(sprintf('Calling delete() on user %d', $user->id));

        $user->groupMemberships()->delete();
        $user->delete();
        $this->deleteEmptyGroups();

        return true;
    }

    #[Override]
    public function find(int $userId): ?User
    {
        return User::find($userId);
    }

    #[Override]
    public function findByEmail(string $email): ?User
    {
        return User::query()->where('email', $email)->first();
    }

    /**
     * Returns the first user in the DB. Generally only works when there is just one.
     */
    #[Override]
    public function first(): ?User
    {
        return User::query()->orderBy('id', 'ASC')->first();
    }

    #[Override]
    public function getInvitedUsers(): Collection
    {
        return InvitedUser::query()->with('user')->get();
    }

    #[Override]
    public function getRole(string $role): ?Role
    {
        return Role::query()->where('name', $role)->first();
    }

    #[Override]
    public function getRoleByUser(User $user): ?string
    {
        /** @var null|Role $role */
        $role = $user->roles()->first();

        return $role?->name;
    }

    /**
     * @throws FireflyException
     */
    #[Override]
    public function getRolesInGroup(User $user, int $groupId): array
    {
        /** @var null|UserGroup $group */
        $group       = UserGroup::find($groupId);
        if (null === $group) {
            throw new FireflyException(sprintf('Could not find group #%d', $groupId));
        }
        $memberships = $group->groupMemberships()->where('user_id', $user->id)->get();
        $roles       = [];

        /** @var GroupMembership $membership */
        foreach ($memberships as $membership) {
            $role    = $membership->userRole;
            $roles[] = $role->title;
        }

        return $roles;
    }

    /**
     * Return basic user information.
     */
    #[Override]
    public function getUserData(User $user): array
    {
        return [
            'has_2fa'             => null !== $user->mfa_secret,
            'is_admin'            => $this->hasRole($user, 'owner'),
            'blocked'             => 1 === (int) $user->blocked,
            'blocked_code'        => $user->blocked_code,
            'accounts'            => $user->accounts()->count(),
            'journals'            => $user->transactionJournals()->count(),
            'transactions'        => $user->transactions()->count(),
            'attachments'         => $user->attachments()->count(),
            'attachments_size'    => $user->attachments()->sum('size'),
            'bills'               => $user->bills()->count(),
            'categories'          => $user->categories()->count(),
            'budgets'             => $user->budgets()->count(),
            'budgets_with_limits' => BudgetLimit::query()
                ->distinct()
                ->leftJoin('budgets', 'budgets.id', '=', 'budget_limits.budget_id')
                ->where('amount', '>', 0)
                ->whereNull('budgets.deleted_at')
                ->where('budgets.user_id', $user->id)
                ->count('budget_limits.budget_id'),
            'rule_groups'         => $user->ruleGroups()->count(),
            'rules'               => $user->rules()->count(),
            'tags'                => $user->tags()->count(),
        ];
    }

    #[Override]
    public function getUserGroups(User $user): Collection
    {
        $memberships = $user->groupMemberships()->get();
        $set         = [];
        $collection  = new Collection();

        /** @var GroupMembership $membership */
        foreach ($memberships as $membership) {
            /** @var null|UserGroup $group */
            $group = $membership->userGroup()->first();
            if (null !== $group) {
                $groupId       = $group->id;
                if (in_array($groupId, array_keys($set), true)) {
                    continue;
                }
                $set[$groupId] = $group;
            }
        }
        $collection->push(...$set);

        return $collection;
    }

    #[Override]
    public function getUsersByRole(string $role): Collection
    {
        return User::leftJoin('role_user', 'role_user.user_id', '=', 'users.id')
            ->leftJoin('roles', 'roles.id', 'role_user.role_id')
            ->where('roles.name', $role)
            ->get()
        ;
    }

    #[Override]
    public function hasRole(Authenticatable|User|null $user, string $role): bool
    {
        if (!$user instanceof Authenticatable) {
            return false;
        }
        if ($user instanceof User) {
            /** @var Role $userRole */
            foreach ($user->roles as $userRole) {
                if ($userRole->name === $role) {
                    return true;
                }
            }
        }

        return false;
    }

    #[Override]
    public function inviteUser(Authenticatable|User|null $user, string $email): InvitedUser
    {
        if (!$user instanceof User) {
            throw new FireflyException('User is not a User object.');
        }
        $now                  = now(config('app.timezone'));
        $now->addDays(2);
        $invitee              = new InvitedUser();
        $invitee->user()->associate($user);
        $invitee->invite_code = Str::random(64);
        $invitee->email       = $email;
        $invitee->redeemed    = false;
        $invitee->expires     = $now;
        $invitee->expires_tz  = $now->format('e');
        $invitee->save();

        return $invitee;
    }

    #[Override]
    public function redeemCode(string $code): void
    {
        $obj = InvitedUser::query()->where('invite_code', $code)->where('redeemed', 0)->first();
        if (null !== $obj) {
            $obj->redeemed = true;
            $obj->save();
        }
    }

    /**
     * Remove any role the user has.
     */
    #[Override]
    public function removeRole(User $user, string $role): void
    {
        $roleObj = $this->getRole($role);
        if (!$roleObj instanceof Role) {
            return;
        }
        $user->roles()->detach($roleObj->id);
    }

    /**
     * Set MFA code.
     */
    #[Override]
    public function setMFACode(User $user, ?string $code): void
    {
        $user->mfa_secret = $code;
        $user->save();
    }

    #[Override]
    public function store(array $data): User
    {
        $user = User::create([
            'blocked'      => $data['blocked'] ?? false,
            'blocked_code' => $data['blocked_code'] ?? null,
            'email'        => $data['email'],
            'password'     => Str::random(24),
        ]);
        $role = $data['role'] ?? '';
        if ('' !== $role) {
            $this->attachRole($user, $role);
        }

        return $user;
    }

    #[Override]
    public function unblockUser(User $user): void
    {
        $user->blocked      = false;
        $user->blocked_code = '';
        $user->save();
    }

    /**
     * Update user info.
     *
     * @throws FireflyException
     */
    #[Override]
    public function update(User $user, array $data): User
    {
        $this->updateEmail($user, $data['email'] ?? '');
        if (array_key_exists('blocked', $data) && is_bool($data['blocked'])) {
            $user->blocked = $data['blocked'];
        }
        if (array_key_exists('blocked_code', $data) && '' !== $data['blocked_code'] && is_string($data['blocked_code'])) {
            $user->blocked_code = $data['blocked_code'];
        }
        if (array_key_exists('role', $data) && '' === $data['role']) {
            $this->removeRole($user, 'owner');
            $this->removeRole($user, 'demo');
        }

        $user->save();

        return $user;
    }

    /**
     * This updates the users email address. Same as changeEmail just without most logging. This makes sure that the
     * undo/confirm routine can't catch this one. The user is NOT blocked.
     *
     * @see changeEmail
     */
    #[Override]
    public function updateEmail(User $user, string $newEmail): bool
    {
        if ('' === $newEmail) {
            return true;
        }
        $oldEmail    = $user->email;

        // save old email as pref
        Preferences::setForUser($user, 'admin_previous_email_latest', $oldEmail, true);
        Preferences::setForUser($user, 'admin_previous_email_'.Carbon::now()->format('Y-m-d-H-i-s'), $oldEmail, true);

        $user->email = $newEmail;
        $user->save();

        return true;
    }

    #[Override]
    public function validateInviteCode(string $code, ?string $email = null): bool
    {
        $now     = today(config('app.timezone'));
        $query   = InvitedUser::query()->where('invite_code', $code)->where('expires', '>', $now->format('Y-m-d H:i:s'))->where('redeemed', 0);
        if (null !== $email) {
            $query->where('email', $email);
        }
        $invitee = $query->first();

        return null !== $invitee;
    }
}
