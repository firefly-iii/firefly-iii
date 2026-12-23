<?php

/*
 * IndexControllerTest.php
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

namespace Tests\integration\Http\Budget;

use Carbon\Carbon;
use FireflyIII\Models\Budget;
use FireflyIII\Models\TransactionCurrency;
use FireflyIII\Models\UserGroup;
use FireflyIII\Repositories\Account\AccountRepositoryInterface;
use FireflyIII\Repositories\Budget\BudgetLimitRepositoryInterface;
use FireflyIII\Repositories\Budget\BudgetRepositoryInterface;
use FireflyIII\Repositories\TransactionGroup\TransactionGroupRepositoryInterface;
use FireflyIII\User;
use Illuminate\Support\Facades\DB;
use Override;
use Tests\integration\TestCase;

/**
 * @internal
 *
 * @coversNothing
 */
final class IndexControllerTest extends TestCase
{
    private ?User $user       = null;
    private ?UserGroup $group = null;
    private ?Budget $food     = null;
    private ?Budget $fun      = null;

    public function testIndexShowsSpentAndBudgetedPerCurrency(): void
    {
        $this->actingAs($this->user);
        $response = $this->get(route('budgets.index', ['2026-12-01', '2026-12-31']));
        $response->assertOk();

        $budgets  = collect($response->viewData('budgets'))->keyBy('name');

        // "Food": limit of 100 EUR (spent 12.50 + 7.50) and one of 40 USD (spent 5.00). One more EUR expense falls outside the limits.
        $food     = $budgets['Food'];
        self::assertCount(2, $food['budgeted']);
        self::assertAmount('-20.00', $this->spent($food, 'EUR', 'spent'));
        self::assertAmount('0.00', $this->spent($food, 'EUR', 'spent_outside'));
        self::assertAmount('-5.00', $this->spent($food, 'USD', 'spent'));
        $limits   = collect($food['budgeted'])->keyBy('currency_name');
        self::assertAmount('100.00', $limits['Euro']['amount']);
        self::assertAmount('-20.00', $limits['Euro']['spent']);
        self::assertAmount('80.00', $limits['Euro']['left']);
        self::assertAmount('40.00', $limits['US Dollar']['amount']);
        self::assertAmount('-5.00', $limits['US Dollar']['spent']);

        // "Fun": no limit at all, so everything it spent is "outside".
        $fun      = $budgets['Fun'];
        self::assertCount(0, $fun['budgeted']);
        self::assertAmount('-9.99', $this->spent($fun, 'EUR', 'spent'));
        self::assertAmount('-9.99', $this->spent($fun, 'EUR', 'spent_outside'));
        self::assertArrayNotHasKey($this->currency('USD')->id, $fun['spent']);
        self::assertArrayNotHasKey($this->currency('GBP')->id, $fun['spent']);

        $sums     = $response->viewData('sums');
        self::assertAmount('-29.99', $sums['spent'][$this->currency('EUR')->id]['amount']);
        self::assertAmount('-5.00', $sums['spent'][$this->currency('USD')->id]['amount']);
    }

    /**
     * The number of queries used to show the budget overview must not depend on the number of enabled currencies.
     */
    public function testQueryCountDoesNotGrowWithCurrencies(): void
    {
        $this->actingAs($this->user);
        $this->group->currencies()->detach($this->currency('GBP')->id);

        $few = $this->countQueries();

        $this->group->currencies()->syncWithoutDetaching([$this->currency('GBP')->id]);
        $this->group->currencies()->syncWithoutDetaching([TransactionCurrency::query()->where('code', 'CHF')->firstOrFail()->id]);

        $many = $this->countQueries();

        self::assertSame($few, $many);
    }

    #[Override]
    protected function setUp(): void
    {
        parent::setUp();
        $this->user  = $this->createAuthenticatedUser();
        $this->group = $this->user->userGroup;
        $this->actingAs($this->user);

        $eur         = $this->currency('EUR');
        $usd         = $this->currency('USD');
        $this->group->currencies()->syncWithoutDetaching([$eur->id, $usd->id, $this->currency('GBP')->id]);
        DB::table('transaction_currency_user_group')->where('user_group_id', $this->group->id)->where('transaction_currency_id', $eur->id)->update(['group_default' => 1]);

        /** @var AccountRepositoryInterface $accounts */
        $accounts    = app(AccountRepositoryInterface::class);
        $accounts->setUser($this->user);
        $asset       = $accounts->store(['name' => 'Main', 'account_type_name' => 'asset', 'account_role' => 'defaultAsset', 'active' => true, 'currency_id' => $eur->id]);
        $assetUsd    = $accounts->store(['name' => 'Main USD', 'account_type_name' => 'asset', 'account_role' => 'defaultAsset', 'active' => true, 'currency_id' => $usd->id]);
        // a liability with a credit direction, of the kind sumExpenses() used to look up on every call.
        $accounts->store(['name' => 'A loan', 'account_type_name' => 'loan', 'liability_type' => 'loan', 'liability_direction' => 'credit', 'interest' => '0', 'interest_period' => 'monthly', 'currency_id' => $eur->id, 'active' => true]);

        /** @var BudgetRepositoryInterface $budgets */
        $budgets     = app(BudgetRepositoryInterface::class);
        $budgets->setUser($this->user);
        $this->food  = $budgets->store(['name' => 'Food', 'active' => true, 'fire_webhooks' => false]);
        $this->fun   = $budgets->store(['name' => 'Fun', 'active' => true, 'fire_webhooks' => false]);

        /** @var BudgetLimitRepositoryInterface $limits */
        $limits      = app(BudgetLimitRepositoryInterface::class);
        $limits->setUser($this->user);
        $start       = Carbon::parse('2026-12-01')->startOfDay();
        $end         = Carbon::parse('2026-12-31')->endOfDay();
        $limits->store(['budget_id' => $this->food->id, 'currency_id' => $eur->id, 'start_date' => $start->copy(), 'end_date' => $end->copy(), 'amount' => '100', 'fire_webhooks' => false]);
        $limits->store(['budget_id' => $this->food->id, 'currency_id' => $usd->id, 'start_date' => $start->copy(), 'end_date' => $end->copy(), 'amount' => '40', 'fire_webhooks' => false]);

        $this->withdrawal($asset, $eur, $this->food, '2026-12-05', '12.50');
        $this->withdrawal($asset, $eur, $this->food, '2026-12-12', '7.50');
        $this->withdrawal($assetUsd, $usd, $this->food, '2026-12-13', '5.00');
        $this->withdrawal($asset, $eur, $this->fun, '2026-12-20', '9.99');
        // outside of the period shown, never counted.
        $this->withdrawal($asset, $eur, $this->food, '2026-11-20', '300.00');
    }

    private static function assertAmount(string $expected, string $actual): void
    {
        // the controller hands over unrounded bc-strings like "-20.000000000000".
        self::assertSame(0, bccomp($expected, $actual, 2), sprintf('Expected %s, got %s', $expected, $actual));
    }

    private function countQueries(): int
    {
        // the first request stores a few preferences, so warm up before counting.
        $this->get(route('budgets.index', ['2026-12-01', '2026-12-31']))->assertOk();

        DB::enableQueryLog();
        DB::flushQueryLog();
        $this->get(route('budgets.index', ['2026-12-01', '2026-12-31']))->assertOk();
        $count = count(DB::getQueryLog());
        DB::disableQueryLog();

        return $count;
    }

    private function currency(string $code): TransactionCurrency
    {
        return TransactionCurrency::query()->where('code', $code)->firstOrFail();
    }

    private function spent(array $budget, string $code, string $key): string
    {
        return $budget['spent'][$this->currency($code)->id][$key];
    }

    private function withdrawal(mixed $source, TransactionCurrency $currency, Budget $budget, string $date, string $amount): void
    {
        /** @var TransactionGroupRepositoryInterface $repository */
        $repository = app(TransactionGroupRepositoryInterface::class);
        $repository->setUser($this->user);
        $repository->store([
            'user'                    => $this->user,
            'user_group'              => $this->group,
            'apply_rules'             => false,
            'fire_webhooks'           => false,
            'group_title'             => null,
            'error_if_duplicate_hash' => false,
            'transactions'            => [[
                'type'             => 'withdrawal',
                'date'             => Carbon::parse($date),
                'amount'           => $amount,
                'description'      => sprintf('Spent %s', $amount),
                'source_id'        => $source->id,
                'destination_name' => 'A shop',
                'currency_id'      => $currency->id,
                'budget_id'        => $budget->id,
                'order'            => 0,
                'reconciled'       => false,
            ]],
        ]);
    }
}
