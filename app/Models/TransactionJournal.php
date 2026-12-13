<?php

/**
 * TransactionJournal.php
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
use FireflyIII\Enums\TransactionTypeEnum;
use FireflyIII\Handlers\Observer\DeletedTransactionJournalObserver;
use FireflyIII\Support\Models\ReturnsIntegerIdTrait;
use FireflyIII\Support\Models\ReturnsIntegerUserIdTrait;
use FireflyIII\User;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder as EloquentBuilder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Override;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

/**
 * @method EloquentBuilder|static before()
 * @method EloquentBuilder|static after()
 * @method static EloquentBuilder|static query()
 * @property null|TransactionGroup $transactionGroup
 * @property Carbon                $date
 * @property int $id
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property int $user_id
 * @property int $user_group_id
 * @property int $transaction_type_id
 * @property int|null $transaction_group_id
 * @property int|null $bill_id
 * @property int|null $transaction_currency_id
 * @property string $description
 * @property string|null $date_tz
 * @property \Illuminate\Support\Carbon|null $interest_date
 * @property \Illuminate\Support\Carbon|null $book_date
 * @property \Illuminate\Support\Carbon|null $process_date
 * @property int $order
 * @property int $tag_count
 * @property bool $encrypted
 * @property bool $completed
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \FireflyIII\Models\Attachment> $attachments
 * @property-read int|null $attachments_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \FireflyIII\Models\AuditLogEntry> $auditLogEntries
 * @property-read int|null $audit_log_entries_count
 * @property-read \FireflyIII\Models\Bill|null $bill
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \FireflyIII\Models\Budget> $budgets
 * @property-read int|null $budgets_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \FireflyIII\Models\Category> $categories
 * @property-read int|null $categories_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \FireflyIII\Models\TransactionJournalLink> $destJournalLinks
 * @property-read int|null $dest_journal_links_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \FireflyIII\Models\Location> $locations
 * @property-read int|null $locations_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \FireflyIII\Models\Note> $notes
 * @property-read int|null $notes_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \FireflyIII\Models\PiggyBankEvent> $piggyBankEvents
 * @property-read int|null $piggy_bank_events_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \FireflyIII\Models\TransactionJournalLink> $sourceJournalLinks
 * @property-read int|null $source_journal_links_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \FireflyIII\Models\Tag> $tags
 * @property-read int|null $tags_count
 * @property-read \FireflyIII\Models\TransactionCurrency|null $transactionCurrency
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \FireflyIII\Models\TransactionJournalMeta> $transactionJournalMeta
 * @property-read int|null $transaction_journal_meta_count
 * @property-read \FireflyIII\Models\TransactionType|null $transactionType
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \FireflyIII\Models\Transaction> $transactions
 * @property-read int|null $transactions_count
 * @property-read User $user
 * @property-read \FireflyIII\Models\UserGroup|null $userGroup
 * @method static EloquentBuilder<static>|TransactionJournal newModelQuery()
 * @method static EloquentBuilder<static>|TransactionJournal newQuery()
 * @method static EloquentBuilder<static>|TransactionJournal onlyTrashed()
 * @method static EloquentBuilder<static>|TransactionJournal transactionTypes(array $types)
 * @method static EloquentBuilder<static>|TransactionJournal whereBillId($value)
 * @method static EloquentBuilder<static>|TransactionJournal whereBookDate($value)
 * @method static EloquentBuilder<static>|TransactionJournal whereCompleted($value)
 * @method static EloquentBuilder<static>|TransactionJournal whereCreatedAt($value)
 * @method static EloquentBuilder<static>|TransactionJournal whereDate($value)
 * @method static EloquentBuilder<static>|TransactionJournal whereDateTz($value)
 * @method static EloquentBuilder<static>|TransactionJournal whereDeletedAt($value)
 * @method static EloquentBuilder<static>|TransactionJournal whereDescription($value)
 * @method static EloquentBuilder<static>|TransactionJournal whereEncrypted($value)
 * @method static EloquentBuilder<static>|TransactionJournal whereId($value)
 * @method static EloquentBuilder<static>|TransactionJournal whereInterestDate($value)
 * @method static EloquentBuilder<static>|TransactionJournal whereOrder($value)
 * @method static EloquentBuilder<static>|TransactionJournal whereProcessDate($value)
 * @method static EloquentBuilder<static>|TransactionJournal whereTagCount($value)
 * @method static EloquentBuilder<static>|TransactionJournal whereTransactionCurrencyId($value)
 * @method static EloquentBuilder<static>|TransactionJournal whereTransactionGroupId($value)
 * @method static EloquentBuilder<static>|TransactionJournal whereTransactionTypeId($value)
 * @method static EloquentBuilder<static>|TransactionJournal whereUpdatedAt($value)
 * @method static EloquentBuilder<static>|TransactionJournal whereUserGroupId($value)
 * @method static EloquentBuilder<static>|TransactionJournal whereUserId($value)
 * @method static EloquentBuilder<static>|TransactionJournal withTrashed(bool $withTrashed = true)
 * @method static EloquentBuilder<static>|TransactionJournal withoutTrashed()
 */
#[ObservedBy([DeletedTransactionJournalObserver::class])]
final class TransactionJournal extends Model
{
    use ReturnsIntegerIdTrait;
    use ReturnsIntegerUserIdTrait;
    use SoftDeletes;

    #[Override]
    protected $fillable = [
        'user_id',
        'user_group_id',
        'transaction_type_id',
        'bill_id',
        'tag_count',
        'transaction_currency_id',
        'description',
        'completed',
        'order',
        'date',
        'date_tz',
    ];

    #[Override]
    protected $hidden   = ['encrypted'];

    /**
     * Checks if tables are joined.
     */
    public static function isJoined(EloquentBuilder $query, string $table): bool
    {
        $joins = $query->getQuery()->joins;
        foreach ($joins as $join) {
            if ($join->table === $table) {
                return true;
            }
        }

        return false;
    }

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
            $journalId = clamp((int) $value, 0, 2_147_483_646);

            /** @var User $user */
            $user      = auth()->user();

            /** @var null|TransactionJournal $journal */
            $journal   = $user->transactionJournals()->where('transaction_journals.id', $journalId)->first(['transaction_journals.*']);
            if (null !== $journal) {
                return $journal;
            }

            throw new NotFoundHttpException();
        }

        throw new AuthenticationException();
    }

    public function attachments(): MorphMany
    {
        return $this->morphMany(Attachment::class, 'attachable');
    }

    public function auditLogEntries(): MorphMany
    {
        return $this->morphMany(AuditLogEntry::class, 'auditable');
    }

    public function bill(): BelongsTo
    {
        return $this->belongsTo(Bill::class);
    }

    public function budgets(): BelongsToMany
    {
        return $this->belongsToMany(Budget::class);
    }

    public function categories(): BelongsToMany
    {
        return $this->belongsToMany(Category::class);
    }

    public function destJournalLinks(): HasMany
    {
        return $this->hasMany(TransactionJournalLink::class, 'destination_id');
    }

    public function isTransfer(): bool
    {
        if (null !== $this->transaction_type_type) {
            return TransactionTypeEnum::TRANSFER->value === $this->transaction_type_type;
        }

        return $this->transactionType->isTransfer();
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

    public function order(): Attribute
    {
        return Attribute::make(get: static fn ($value): int => (int) $value);
    }

    public function piggyBankEvents(): HasMany
    {
        return $this->hasMany(PiggyBankEvent::class);
    }

    public function scopeAfter(EloquentBuilder $query, Carbon $date): EloquentBuilder
    {
        return $query->where('transaction_journals.date', '>=', $date->format('Y-m-d H:i:s'));
    }

    public function scopeBefore(EloquentBuilder $query, Carbon $date): EloquentBuilder
    {
        return $query->where('transaction_journals.date', '<=', $date->format('Y-m-d H:i:s'));
    }

    public function sourceJournalLinks(): HasMany
    {
        return $this->hasMany(TransactionJournalLink::class, 'source_id');
    }

    public function tags(): BelongsToMany
    {
        return $this->belongsToMany(Tag::class);
    }

    public function transactionCurrency(): BelongsTo
    {
        return $this->belongsTo(TransactionCurrency::class);
    }

    public function transactionGroup(): BelongsTo
    {
        return $this->belongsTo(TransactionGroup::class);
    }

    public function transactionJournalMeta(): HasMany
    {
        return $this->hasMany(TransactionJournalMeta::class);
    }

    public function transactions(): HasMany
    {
        return $this->hasMany(Transaction::class);
    }

    public function transactionType(): BelongsTo
    {
        return $this->belongsTo(TransactionType::class);
    }

    public function transactionTypeId(): Attribute
    {
        return Attribute::make(get: static fn ($value): int => (int) $value);
    }

    #[Scope]
    public function transactionTypes(EloquentBuilder $query, array $types): void
    {
        if (!self::isJoined($query, 'transaction_types')) {
            $query->leftJoin('transaction_types', 'transaction_types.id', '=', 'transaction_journals.transaction_type_id');
        }
        if (0 !== count($types)) {
            $query->whereIn('transaction_types.type', $types);
        }
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function userGroup(): BelongsTo
    {
        return $this->belongsTo(UserGroup::class);
    }

    #[Override]
    protected function casts(): array
    {
        return [
            'created_at'    => 'datetime',
            'updated_at'    => 'datetime',
            'deleted_at'    => 'datetime',
            'date'          => SeparateTimezoneCaster::class,
            'interest_date' => 'date',
            'book_date'     => 'date',
            'process_date'  => 'date',
            'order'         => 'int',
            'tag_count'     => 'int',
            'encrypted'     => 'boolean',
            'completed'     => 'boolean',
            'user_id'       => 'integer',
            'user_group_id' => 'integer',
        ];
    }
}
