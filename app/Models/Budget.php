<?php

/**
 * Budget.php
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
use FireflyIII\Support\Models\ReturnsIntegerUserIdTrait;
use FireflyIII\User;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;
use Override;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

/**
 * @property int                                 $id
 * @property null|Carbon                         $created_at
 * @property null|Carbon                         $updated_at
 * @property null|Carbon                         $deleted_at
 * @property int                                 $user_id
 * @property int                                 $user_group_id
 * @property string                              $name
 * @property bool                                $active
 * @property bool                                $encrypted
 * @property int                                 $order
 * @property Collection<int, Attachment>         $attachments
 * @property null|int                            $attachments_count
 * @property Collection<int, AutoBudget>         $autoBudgets
 * @property null|int                            $auto_budgets_count
 * @property Collection<int, BudgetLimit>        $budgetlimits
 * @property null|int                            $budgetlimits_count
 * @property Collection<int, Note>               $notes
 * @property null|int                            $notes_count
 * @property Collection<int, PeriodStatistic>    $primaryPeriodStatistics
 * @property null|int                            $primary_period_statistics_count
 * @property Collection<int, TransactionJournal> $transactionJournals
 * @property null|int                            $transaction_journals_count
 * @property Collection<int, Transaction>        $transactions
 * @property null|int                            $transactions_count
 * @property User                                $user
 *
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Budget newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Budget newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Budget onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Budget query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Budget whereActive($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Budget whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Budget whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Budget whereEncrypted($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Budget whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Budget whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Budget whereOrder($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Budget whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Budget whereUserGroupId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Budget whereUserId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Budget withTrashed(bool $withTrashed = true)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Budget withoutTrashed()
 */
final class Budget extends Model
{
    use ReturnsIntegerIdTrait;
    use ReturnsIntegerUserIdTrait;
    use SoftDeletes;

    #[Override]
    protected $fillable = ['user_id', 'user_group_id', 'name', 'active', 'order', 'user_group_id'];

    #[Override]
    protected $hidden   = ['encrypted'];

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
            $budgetId = clamp((int) $value, 0, 2_147_483_646);

            /** @var User $user */
            $user     = auth()->user();

            /** @var null|Budget $budget */
            $budget   = $user->budgets()->find($budgetId);
            if (null !== $budget) {
                return $budget;
            }

            throw new NotFoundHttpException();
        }

        throw new AuthenticationException();
    }

    public function attachments(): MorphMany
    {
        return $this->morphMany(Attachment::class, 'attachable');
    }

    public function autoBudgets(): HasMany
    {
        return $this->hasMany(AutoBudget::class);
    }

    public function budgetlimits(): HasMany
    {
        return $this->hasMany(BudgetLimit::class);
    }

    /**
     * Get all of the notes.
     */
    public function notes(): MorphMany
    {
        return $this->morphMany(Note::class, 'noteable');
    }

    public function order(): Attribute
    {
        return Attribute::make(get: static fn ($value): int => (int) $value);
    }

    public function primaryPeriodStatistics(): MorphMany
    {
        return $this->morphMany(PeriodStatistic::class, 'primary_statable');
    }

    public function transactionJournals(): BelongsToMany
    {
        return $this->belongsToMany(TransactionJournal::class, 'budget_transaction_journal', 'budget_id');
    }

    public function transactions(): BelongsToMany
    {
        return $this->belongsToMany(Transaction::class, 'budget_transaction', 'budget_id');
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
            'active'        => 'boolean',
            'encrypted'     => 'boolean',
            'user_id'       => 'integer',
            'user_group_id' => 'integer',
        ];
    }
}
