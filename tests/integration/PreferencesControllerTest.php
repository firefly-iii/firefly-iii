<?php

declare(strict_types=1);

namespace Tests\integration;

use FireflyIII\Enums\AccountTypeEnum;
use FireflyIII\Models\Account;
use FireflyIII\Models\Preference;
use FireflyIII\Models\TransactionCurrency;
use FireflyIII\User;
use RuntimeException;

/**
 * @internal
 *
 * @coversNothing
 */
final class PreferencesControllerTest extends TestCase
{
    private User $user;
    private Account $account;

    public function testSavesBothPreferenceGroups(): void
    {
        $this->post(route('preferences.update'), $this->formData())
            ->assertRedirect(route('preferences.index'));

        self::assertSame([$this->account->id], $this->preference('frontpageaccounts'));
        self::assertSame(['categories', 'expense_accounts'], $this->preference('dashboard'));
    }

    public function testCanDisableEveryDashboardOption(): void
    {
        $data = $this->formData();
        unset($data['dashboard']);

        $this->post(route('preferences.update'), $data)->assertRedirect(route('preferences.index'));

        self::assertSame([], $this->preference('dashboard'));
        self::assertSame([$this->account->id], $this->preference('frontpageaccounts'));
    }

    public function testDashboardShowsSectionsByDefault(): void
    {
        $this->withoutVite();

        $this->get(route('index'))->assertOk()
            ->assertSee('id="accounts-chart"', false)
            ->assertSee('id="sankey-chart"', false)
            ->assertSee('id="budgets-chart"', false)
            ->assertSee('id="categories-chart"', false)
            ->assertSee('id="tags-chart"', false)
            ->assertSee('id="expense-accounts-chart"', false)
            ->assertSee('id="revenue-accounts-chart"', false);
    }

    public function testDashboardShowsOnlyEnabledSections(): void
    {
        $this->withoutVite();
        $data              = $this->formData();
        $data['dashboard'] = ['your_accounts', 'categories'];
        $this->post(route('preferences.update'), $data)->assertRedirect();

        $this->get(route('index'))->assertOk()
            ->assertSee('id="accounts-chart"', false)
            ->assertDontSee('id="sankey-chart"', false)
            ->assertDontSee('id="budgets-chart"', false)
            ->assertSee('id="categories-chart"', false)
            ->assertDontSee('id="tags-chart"', false)
            ->assertDontSee('id="expense-accounts-chart"', false)
            ->assertDontSee('id="revenue-accounts-chart"', false);
    }

    public function testDashboardShowsOtherEnabledSections(): void
    {
        $this->withoutVite();
        $data              = $this->formData();
        $data['dashboard'] = ['in_out', 'budgets'];
        $this->post(route('preferences.update'), $data)->assertRedirect();

        $this->get(route('index'))->assertOk()
            ->assertDontSee('id="accounts-chart"', false)
            ->assertSee('id="sankey-chart"', false)
            ->assertSee('id="budgets-chart"', false)
            ->assertDontSee('id="categories-chart"', false);
    }

    public function testDashboardCanHideEveryConfigurableSection(): void
    {
        $this->withoutVite();
        $data = $this->formData();
        unset($data['dashboard']);
        $this->post(route('preferences.update'), $data)->assertRedirect();

        $this->get(route('index'))->assertOk()
            ->assertDontSee('id="accounts-chart"', false)
            ->assertDontSee('id="sankey-chart"', false)
            ->assertDontSee('id="budgets-chart"', false)
            ->assertDontSee('id="categories-chart"', false)
            ->assertDontSee('id="tags-chart"', false)
            ->assertSee('id="all_transactions"', false)
            ->assertDontSee('id="expense-accounts-chart"', false)
            ->assertDontSee('id="revenue-accounts-chart"', false);
    }

    public function testAccountChartsCanBeEnabledIndependently(): void
    {
        $this->withoutVite();
        $data              = $this->formData();
        $data['dashboard'] = ['expense_accounts'];
        $this->post(route('preferences.update'), $data)->assertRedirect();
        self::assertSame(['expense_accounts'], $this->preference('dashboard'));
        $preferences = $this->get(route('preferences.index'))->assertOk()
            ->assertSee('value="expense_accounts"', false)
            ->assertSee('value="revenue_accounts"', false);
        self::assertMatchesRegularExpression('/value="expense_accounts"\s+checked/', $preferences->getContent());
        self::assertDoesNotMatchRegularExpression('/value="revenue_accounts"\s+checked/', $preferences->getContent());
        $this->get(route('index'))->assertOk()
            ->assertSee('id="expense-accounts-chart"', false)
            ->assertDontSee('id="revenue-accounts-chart"', false);

        $data['dashboard'] = ['revenue_accounts'];
        $this->post(route('preferences.update'), $data)->assertRedirect();
        self::assertSame(['revenue_accounts'], $this->preference('dashboard'));
        $this->get(route('index'))->assertOk()
            ->assertDontSee('id="expense-accounts-chart"', false)
            ->assertSee('id="revenue-accounts-chart"', false);
    }

    public function testExistingDashboardPreferenceKeepsAccountChartsVisibleAfterMigration(): void
    {
        $data              = $this->formData();
        $data['dashboard'] = [];
        $this->post(route('preferences.update'), $data)->assertRedirect();

        $migration = require database_path('migrations/2026_12_15_000000_add_dashboard_account_sections.php');
        $migration->up();

        self::assertSame(['expense_accounts', 'revenue_accounts'], $this->preference('dashboard'));
        $this->withoutVite();
        $preferences = $this->get(route('preferences.index'))->assertOk()
            ->assertSee('value="expense_accounts"', false)
            ->assertSee('value="revenue_accounts"', false);
        self::assertMatchesRegularExpression('/value="expense_accounts"\s+checked/', $preferences->getContent());
        self::assertMatchesRegularExpression('/value="revenue_accounts"\s+checked/', $preferences->getContent());
        $this->get(route('index'))->assertOk()
            ->assertSee('id="expense-accounts-chart"', false)
            ->assertSee('id="revenue-accounts-chart"', false)
            ->assertDontSee('id="categories-chart"', false);
    }

    public function testMigrationPreservesPreviouslyEnabledSections(): void
    {
        $data              = $this->formData();
        $data['dashboard'] = ['categories'];
        $this->post(route('preferences.update'), $data)->assertRedirect();

        $migration = require database_path('migrations/2026_12_15_000000_add_dashboard_account_sections.php');
        $migration->up();

        self::assertSame(['categories', 'expense_accounts', 'revenue_accounts'], $this->preference('dashboard'));
    }

    public function testDashboardCanShowTagsWithoutCategories(): void
    {
        $this->withoutVite();
        $data              = $this->formData();
        $data['dashboard'] = ['tags'];
        $this->post(route('preferences.update'), $data)->assertRedirect();

        $this->get(route('index'))->assertOk()
            ->assertSee('id="tags-chart"', false)
            ->assertDontSee('id="categories-chart"', false);
    }

    public function testKeepsExistingAccountsWhenNoneAreSelected(): void
    {
        $this->post(route('preferences.update'), $this->formData())->assertRedirect();
        $data = $this->formData();
        unset($data['frontpageAccounts']);

        $this->post(route('preferences.update'), $data)->assertRedirect();

        self::assertSame([$this->account->id], $this->preference('frontpageaccounts'));
        self::assertSame(['categories', 'expense_accounts'], $this->preference('dashboard'));
    }

    public function testSavesDashboardWhenAccountsFail(): void
    {
        $this->assertIndependentSave('frontpageaccounts', 'dashboard', ['categories', 'expense_accounts']);
    }

    public function testSavesAccountsWhenDashboardFails(): void
    {
        $this->assertIndependentSave('dashboard', 'frontpageaccounts', [$this->account->id]);
    }

    public function testAttemptsBothGroupsWhenBothFail(): void
    {
        $attempts = [];
        Preference::saving(static function (Preference $preference) use (&$attempts): void {
            if (in_array($preference->name, ['frontpageaccounts', 'dashboard'], true)) {
                $attempts[] = $preference->name;
                throw new RuntimeException('Preference save failed: '.$preference->name);
            }
        });

        $this->withoutExceptionHandling();
        try {
            $this->post(route('preferences.update'), $this->formData());
            self::fail('Expected the preference saves to fail.');
        } catch (RuntimeException $exception) {
            self::assertSame('Preference save failed: frontpageaccounts', $exception->getMessage());
        }

        self::assertSame(['frontpageaccounts', 'dashboard'], $attempts);
    }

    public function testNewUserInitializesDashboardWithAccounts(): void
    {
        $currency = TransactionCurrency::query()->where('code', 'EUR')->firstOrFail();

        $this->post(route('new-user.submit'), [
            'language'                        => 'en_US',
            'bank_name'                       => 'New account',
            'bank_balance'                    => '0',
            'amount_currency_id_bank_balance' => $currency->id,
        ])->assertRedirect(route('index'));

        self::assertNotEmpty($this->preference('frontpageaccounts'));
        self::assertSame(
            ['your_accounts', 'in_out', 'budgets', 'categories', 'tags', 'expense_accounts', 'revenue_accounts'],
            $this->preference('dashboard')
        );
    }

    protected function setUp(): void
    {
        parent::setUp();

        $this->user    = $this->createAuthenticatedUser();
        $this->actingAs($this->user);
        $this->account = Account::factory()->for($this->user)->withType(AccountTypeEnum::ASSET)->create();
    }

    private function formData(): array
    {
        return [
            'frontpageAccounts' => [$this->account->id],
            'dashboard'         => ['categories', 'expense_accounts'],
            'viewRange'         => '1M',
            'language'          => 'en_US',
            'locale'            => 'equal',
            'listPageSize'      => 50,
        ];
    }

    private function preference(string $name): mixed
    {
        return Preference::query()->where('user_id', $this->user->id)->where('name', $name)->firstOrFail()->data;
    }

    private function assertIndependentSave(string $failed, string $saved, array $expected): void
    {
        Preference::saving(static function (Preference $preference) use ($failed): void {
            if ($preference->name === $failed) {
                throw new RuntimeException('Preference save failed: '.$failed);
            }
        });

        $this->withoutExceptionHandling();
        try {
            $this->post(route('preferences.update'), $this->formData());
            self::fail('Expected the preference save to fail.');
        } catch (RuntimeException $exception) {
            self::assertSame('Preference save failed: '.$failed, $exception->getMessage());
        }

        self::assertSame($expected, $this->preference($saved));
    }
}
