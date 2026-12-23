<?php

/*
 * TransactionJournalFactoryMetaTest.php
 * Copyright (c) 2026 james@firefly-iii.org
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
 * along with this program.  If not, see https://www.gnu.org/licenses/.
 */

declare(strict_types=1);

namespace Tests\integration\Factory;

use Carbon\Carbon;
use FireflyIII\Models\TransactionCurrency;
use FireflyIII\Models\TransactionJournal;
use FireflyIII\Repositories\Account\AccountRepositoryInterface;
use FireflyIII\Repositories\TransactionGroup\TransactionGroupRepositoryInterface;
use FireflyIII\User;
use Illuminate\Support\Facades\DB;
use Tests\integration\TestCase;

/**
 * @internal
 *
 * @coversNothing
 */
final class TransactionJournalFactoryMetaTest extends TestCase
{
    private ?User $user = null;

    public function testOnlyFieldsWithAValueGetAMetaRow(): void
    {
        $journal = $this->store(['external_id' => 'ext-123', 'internal_reference' => 'ref-9']);

        $rows    = DB::table('journal_meta')->where('transaction_journal_id', $journal->id)->orderBy('name')->pluck('data', 'name')->all();
        // import_hash_v2 is always stored.
        self::assertSame(['external_id', 'import_hash_v2', 'internal_reference'], array_keys($rows));
        self::assertSame('"ext-123"', $rows['external_id']);
        self::assertSame('"ref-9"', $rows['internal_reference']);
    }

    public function testOnlyTheImportHashWithoutValues(): void
    {
        $journal = $this->store([]);

        // only the import hash.
        self::assertSame(['import_hash_v2'], DB::table('journal_meta')->where('transaction_journal_id', $journal->id)->pluck('name')->all());
    }

    public function testFewerQueriesWhenFieldsAreEmpty(): void
    {
        // warm up.
        $this->store([]);

        DB::enableQueryLog();
        DB::flushQueryLog();
        $this->store([]);
        $metaQueries = count(array_filter(DB::getQueryLog(), static fn (array $q): bool => str_contains($q['query'], 'journal_meta')));
        DB::disableQueryLog();

        // used to be a select for each of the ~25 optional fields. Now: the lookup and insert of the import hash.
        self::assertLessThan(5, $metaQueries);
    }

    private function store(array $extra): TransactionJournal
    {
        $user  = $this->user ??= $this->createAuthenticatedUser();
        $this->actingAs($user);
        $eur   = TransactionCurrency::query()->where('code', 'EUR')->firstOrFail();
        $user->userGroup->currencies()->syncWithoutDetaching([$eur->id]);
        DB::table('transaction_currency_user_group')->where('user_group_id', $user->user_group_id)->where('transaction_currency_id', $eur->id)->update(['group_default' => 1]);

        /** @var AccountRepositoryInterface $accounts */
        $accounts = app(AccountRepositoryInterface::class);
        $accounts->setUser($user);
        $asset    = $accounts->findByName('Main', ['Asset account']) ?? $accounts->store(['name' => 'Main', 'account_type_name' => 'asset', 'account_role' => 'defaultAsset', 'active' => true, 'currency_id' => $eur->id]);

        /** @var TransactionGroupRepositoryInterface $repository */
        $repository = app(TransactionGroupRepositoryInterface::class);
        $repository->setUser($user);
        $group      = $repository->store([
            'user'                    => $user,
            'user_group'              => $user->userGroup,
            'apply_rules'             => false,
            'fire_webhooks'           => false,
            'group_title'             => null,
            'error_if_duplicate_hash' => false,
            'transactions'            => [[
                'type'             => 'withdrawal',
                'date'             => Carbon::parse('2026-12-20'),
                'amount'           => '5.00',
                'description'      => 'Meta test '.random_int(1, 1_000_000),
                'source_id'        => $asset->id,
                'destination_name' => 'A shop',
                'currency_id'      => $eur->id,
                'order'            => 0,
                'reconciled'       => false,
            ] + $extra],
        ]);

        return $group->transactionJournals()->first();
    }
}
