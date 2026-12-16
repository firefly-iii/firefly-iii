<?php

declare(strict_types=1);

namespace Tests\integration;

use Carbon\Carbon;
use FireflyIII\Enums\AccountTypeEnum;
use FireflyIII\Models\Account;
use FireflyIII\Models\Tag;
use FireflyIII\Models\TransactionCurrency;
use FireflyIII\Models\UserGroup;
use FireflyIII\Support\Facades\AppConfiguration;
use FireflyIII\Support\Facades\Preferences;
use FireflyIII\Support\Singleton\PreferencesSingleton;
use FireflyIII\User;
use Illuminate\Support\Facades\DB;

/**
 * @internal
 *
 * @coversNothing
 */
final class TagDashboardChartTest extends TestCase
{
    private User $user;
    private Account $asset;
    private Account $expense;

    public function testGroupsExpensesByEachTagAndCurrency(): void
    {
        $food = $this->tag('Food');
        $family = $this->tag('Family');
        $eur = TransactionCurrency::query()->where('code', 'EUR')->firstOrFail();
        $usd = TransactionCurrency::query()->where('code', 'USD')->firstOrFail();
        $this->transaction('2025-01-15', '12.50', $eur, [$food, $family]);
        $this->transaction('2025-01-20', '7.50', $eur, [$food]);
        $this->transaction('2025-01-21', '5', $usd, [$family]);
        $this->transaction('2025-02-01', '100', $eur, [$food]);
        $this->transaction('2025-01-22', '200', $eur, [$food], 'Deposit');
        $this->transaction('2025-01-23', '300', $eur, []);

        $response = $this->withSession([
            'start' => Carbon::parse('2025-01-01'),
            'end'   => Carbon::parse('2025-01-31'),
        ])->getJson(route('chart.tag.frontpage'))->assertOk();

        self::assertSame(['EUR', 'USD'], $response->json('labels'));
        self::assertEquals(1, $response->json('minimum_step'));
        $datasets = collect($response->json('datasets'))->keyBy('label');
        self::assertCount(3, $datasets);
        self::assertEquals([20, null], $datasets['Food (EUR)']['data']);
        self::assertEquals([12.5, null], $datasets['Family (EUR)']['data']);
        self::assertEquals([null, 5], $datasets['Family (USD)']['data']);
    }

    public function testMinimumStepDependsOnIndividualTransactions(): void
    {
        $food = $this->tag('Food');
        $eur = TransactionCurrency::query()->where('code', 'EUR')->firstOrFail();
        $this->transaction('2025-01-15', '0.75', $eur, [$food]);
        $this->transaction('2025-01-16', '0.75', $eur, [$food]);

        $response = $this->withSession([
            'start' => Carbon::parse('2025-01-01'),
            'end'   => Carbon::parse('2025-01-31'),
        ])->getJson(route('chart.tag.frontpage'))->assertOk();

        self::assertEquals(0.5, $response->json('minimum_step'));
        self::assertEquals([1.5], $response->json('datasets.0.data'));
    }

    public function testMinimumStepIsOneAtTheThreshold(): void
    {
        $eur = TransactionCurrency::query()->where('code', 'EUR')->firstOrFail();
        $this->transaction('2025-01-15', '1', $eur, [$this->tag('Food')]);

        $this->withSession([
            'start' => Carbon::parse('2025-01-01'),
            'end'   => Carbon::parse('2025-01-31'),
        ])->getJson(route('chart.tag.frontpage'))->assertOk()->assertJson(['minimum_step' => 1]);
    }

    public function testReturnsEmptyChartWithoutTags(): void
    {
        $this->getJson(route('chart.tag.frontpage'))->assertOk()->assertExactJson([]);
    }

    public function testGroupsSplitTransactionsByTheirOwnTags(): void
    {
        $food = $this->tag('Food');
        $family = $this->tag('Family');
        $eur = TransactionCurrency::query()->where('code', 'EUR')->firstOrFail();
        $group = $this->transaction('2025-01-15', '12', $eur, [$food]);
        $this->transaction('2025-01-15', '5', $eur, [$family], 'Withdrawal', null, $group);

        $response = $this->withSession([
            'start' => Carbon::parse('2025-01-01'),
            'end'   => Carbon::parse('2025-01-31'),
        ])->getJson(route('chart.tag.frontpage'))->assertOk();

        $datasets = collect($response->json('datasets'))->keyBy('label');
        self::assertCount(2, $datasets);
        self::assertEquals([12], $datasets['Food (EUR)']['data']);
        self::assertEquals([5], $datasets['Family (EUR)']['data']);
    }

    public function testConvertsExpensesToPrimaryCurrency(): void
    {
        $eur = TransactionCurrency::query()->where('code', 'EUR')->firstOrFail();
        $usd = TransactionCurrency::query()->where('code', 'USD')->firstOrFail();
        $this->user->userGroup->currencies()->syncWithoutDetaching([$eur->id => ['group_default' => true]]);
        AppConfiguration::set('enable_exchange_rates', true);
        Preferences::set('convert_to_primary', true);
        PreferencesSingleton::getInstance()->resetPreferences();
        $food = $this->tag('Food');
        $this->transaction('2025-01-15', '10', $usd, [$food], 'Withdrawal', '8');
        $this->transaction('2025-01-16', '2', $eur, [$food]);

        $response = $this->withSession([
            'start' => Carbon::parse('2025-01-01'),
            'end'   => Carbon::parse('2025-01-31'),
        ])->getJson(route('chart.tag.frontpage'))->assertOk();

        self::assertSame(['EUR'], $response->json('labels'));
        self::assertSame('Food (EUR)', $response->json('datasets.0.label'));
        self::assertEquals([10], $response->json('datasets.0.data'));
    }

    public function testExcludesOtherUsersAndDeletedTags(): void
    {
        $food = $this->tag('Food');
        $deleted = $this->tag('Deleted');
        $deleted->delete();
        $group = UserGroup::create(['title' => 'another group']);
        $other = User::create(['email' => 'other@example.com', 'password' => 'password', 'user_group_id' => $group->id]);
        $otherTag = Tag::create([
            'user_id'       => $other->id,
            'user_group_id' => $group->id,
            'tag'           => 'Other user',
            'tag_mode'      => 'nothing',
        ]);
        $eur = TransactionCurrency::query()->where('code', 'EUR')->firstOrFail();
        $this->transaction('2025-01-15', '12', $eur, [$food, $deleted, $otherTag]);
        $user = $this->user;
        $asset = $this->asset;
        $expense = $this->expense;
        $this->user = $other;
        $this->asset = Account::factory()->for($other)->withType(AccountTypeEnum::ASSET)->create();
        $this->expense = Account::factory()->for($other)->withType(AccountTypeEnum::EXPENSE)->create();
        $this->transaction('2025-01-16', '999', $eur, [$otherTag]);
        $this->user = $user;
        $this->asset = $asset;
        $this->expense = $expense;

        $response = $this->withSession([
            'start' => Carbon::parse('2025-01-01'),
            'end'   => Carbon::parse('2025-01-31'),
        ])->getJson(route('chart.tag.frontpage'))->assertOk();

        self::assertSame(['Food (EUR)'], array_column($response->json('datasets'), 'label'));
        self::assertEquals([12], $response->json('datasets.0.data'));
    }

    protected function setUp(): void
    {
        parent::setUp();

        $this->user = $this->createAuthenticatedUser();
        $this->actingAs($this->user);
        PreferencesSingleton::getInstance()->resetPreferences();
        $this->asset = Account::factory()->for($this->user)->withType(AccountTypeEnum::ASSET)->create();
        $this->expense = Account::factory()->for($this->user)->withType(AccountTypeEnum::EXPENSE)->create();
    }

    private function tag(string $name): Tag
    {
        return Tag::create([
            'user_id'       => $this->user->id,
            'user_group_id' => $this->user->user_group_id,
            'tag'           => $name,
            'tag_mode'      => 'nothing',
        ]);
    }

    private function transaction(string $date, string $amount, TransactionCurrency $currency, array $tags, string $type = 'Withdrawal', ?string $nativeAmount = null, ?int $group = null): int
    {
        $group ??= DB::table('transaction_groups')->insertGetId([
            'user_id'       => $this->user->id,
            'user_group_id' => $this->user->user_group_id,
        ]);
        $journal = DB::table('transaction_journals')->insertGetId([
            'user_id'                 => $this->user->id,
            'user_group_id'           => $this->user->user_group_id,
            'transaction_group_id'    => $group,
            'transaction_type_id'     => DB::table('transaction_types')->where('type', $type)->value('id'),
            'transaction_currency_id' => $currency->id,
            'description'             => 'Test transaction',
            'date'                    => $date.' 12:00:00',
            'tag_count'               => count($tags),
        ]);
        foreach ([$this->asset->id => '-'.$amount, $this->expense->id => $amount] as $account => $value) {
            DB::table('transactions')->insert([
                'account_id'              => $account,
                'transaction_journal_id'  => $journal,
                'transaction_currency_id' => $currency->id,
                'amount'                  => $value,
                'native_amount'           => null !== $nativeAmount ? ($account === $this->asset->id ? '-'.$nativeAmount : $nativeAmount) : null,
            ]);
        }
        foreach ($tags as $tag) {
            DB::table('tag_transaction_journal')->insert([
                'tag_id'                 => $tag->id,
                'transaction_journal_id' => $journal,
            ]);
        }

        return $group;
    }
}
