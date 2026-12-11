# Route inventory (static discovery)

Generated from `php artisan route:list --json` with ENABLE_EXCHANGE_RATES=true for discovery only. Controllers are mapped to literal view names found in their source; dynamic, inherited, API, and indirect views require manual review. No permission or rendered-state coverage is implied.

| Method | URI | Route name | Action | Candidate views |
| --- | --- | --- | --- | --- |
| GET / HEAD | / | index | FireflyIII\Http\Controllers\HomeController@index | index |
| GET / HEAD | _debugbar/assets/javascript | debugbar.assets.js | Barryvdh\Debugbar\Controllers\AssetController@js |  |
| GET / HEAD | _debugbar/assets/stylesheets | debugbar.assets.css | Barryvdh\Debugbar\Controllers\AssetController@css |  |
| DELETE | _debugbar/cache/{key}/{tags?} | debugbar.cache.delete | Barryvdh\Debugbar\Controllers\CacheController@delete |  |
| GET / HEAD | _debugbar/clockwork/{id} | debugbar.clockwork | Barryvdh\Debugbar\Controllers\OpenHandlerController@clockwork |  |
| GET / HEAD | _debugbar/open | debugbar.openhandler | Barryvdh\Debugbar\Controllers\OpenHandlerController@handle |  |
| POST | _debugbar/queries/explain | debugbar.queries.explain | Barryvdh\Debugbar\Controllers\QueriesController@explain |  |
| POST | _ignition/execute-solution | ignition.executeSolution | Spatie\LaravelIgnition\Http\Controllers\ExecuteSolutionController |  |
| GET / HEAD | _ignition/health-check | ignition.healthCheck | Spatie\LaravelIgnition\Http\Controllers\HealthCheckController |  |
| POST | _ignition/update-config | ignition.updateConfig | Spatie\LaravelIgnition\Http\Controllers\UpdateConfigController |  |
| GET / HEAD | accounts/create/{objectType} | accounts.create | FireflyIII\Http\Controllers\Account\CreateController@create | accounts.create |
| GET / HEAD | accounts/delete/{account} | accounts.delete | FireflyIII\Http\Controllers\Account\DeleteController@delete | accounts.delete |
| POST | accounts/destroy/{account} | accounts.destroy | FireflyIII\Http\Controllers\Account\DeleteController@destroy | accounts.delete |
| GET / HEAD | accounts/edit/{account} | accounts.edit | FireflyIII\Http\Controllers\Account\EditController@edit | accounts.edit |
| GET / HEAD | accounts/reconcile/{account}/index/{start_date?}/{end_date?} | accounts.reconcile | FireflyIII\Http\Controllers\Account\ReconcileController@reconcile | accounts.reconcile.index |
| GET / HEAD | accounts/reconcile/{account}/overview/{start_date?}/{end_date?} | accounts.reconcile.overview | FireflyIII\Http\Controllers\Json\ReconcileController@overview | accounts.reconcile.overview, accounts.reconcile.transactions |
| POST | accounts/reconcile/{account}/submit/{start_date?}/{end_date?} | accounts.reconcile.submit | FireflyIII\Http\Controllers\Account\ReconcileController@submit | accounts.reconcile.index |
| GET / HEAD | accounts/reconcile/{account}/transactions/{start_date?}/{end_date?} | accounts.reconcile.transactions | FireflyIII\Http\Controllers\Json\ReconcileController@transactions | accounts.reconcile.overview, accounts.reconcile.transactions |
| GET / HEAD | accounts/show/{account?}/{start_date?}/{end_date?} | accounts.show | FireflyIII\Http\Controllers\Account\ShowController@show | accounts.show |
| GET / HEAD | accounts/show/{account}/all | accounts.show.all | FireflyIII\Http\Controllers\Account\ShowController@showAll | accounts.show |
| POST | accounts/store | accounts.store | FireflyIII\Http\Controllers\Account\CreateController@store | accounts.create |
| POST | accounts/update/{account} | accounts.update | FireflyIII\Http\Controllers\Account\EditController@update | accounts.edit |
| GET / HEAD | accounts/{objectType} | accounts.index | FireflyIII\Http\Controllers\Account\IndexController@index | accounts.index |
| GET / HEAD | api/v1/about | api.v1.about.index | FireflyIII\Api\V1\Controllers\System\AboutController@about |  |
| GET / HEAD | api/v1/about/user | api.v1.about.user | FireflyIII\Api\V1\Controllers\System\AboutController@user |  |
| GET / HEAD | api/v1/accounts | api.v1.accounts.index | FireflyIII\Api\V1\Controllers\Models\Account\ShowController@index |  |
| POST | api/v1/accounts | api.v1.accounts.store | FireflyIII\Api\V1\Controllers\Models\Account\StoreController@store |  |
| GET / HEAD | api/v1/accounts/{account} | api.v1.accounts.show | FireflyIII\Api\V1\Controllers\Models\Account\ShowController@show |  |
| PUT | api/v1/accounts/{account} | api.v1.accounts.update | FireflyIII\Api\V1\Controllers\Models\Account\UpdateController@update |  |
| DELETE | api/v1/accounts/{account} | api.v1.accounts.delete | FireflyIII\Api\V1\Controllers\Models\Account\DestroyController@destroy |  |
| GET / HEAD | api/v1/accounts/{account}/attachments | api.v1.accounts.attachments | FireflyIII\Api\V1\Controllers\Models\Account\ListController@attachments |  |
| GET / HEAD | api/v1/accounts/{account}/piggy-banks | api.v1.accounts.piggy-banks | FireflyIII\Api\V1\Controllers\Models\Account\ListController@piggyBanks |  |
| GET / HEAD | api/v1/accounts/{account}/transactions | api.v1.accounts.transactions | FireflyIII\Api\V1\Controllers\Models\Account\ListController@transactions |  |
| GET / HEAD | api/v1/attachments | api.v1.attachments.index | FireflyIII\Api\V1\Controllers\Models\Attachment\ShowController@index |  |
| POST | api/v1/attachments | api.v1.attachments.store | FireflyIII\Api\V1\Controllers\Models\Attachment\StoreController@store |  |
| GET / HEAD | api/v1/attachments/{attachment} | api.v1.attachments.show | FireflyIII\Api\V1\Controllers\Models\Attachment\ShowController@show |  |
| PUT | api/v1/attachments/{attachment} | api.v1.attachments.update | FireflyIII\Api\V1\Controllers\Models\Attachment\UpdateController@update |  |
| DELETE | api/v1/attachments/{attachment} | api.v1.attachments.delete | FireflyIII\Api\V1\Controllers\Models\Attachment\DestroyController@destroy |  |
| GET / HEAD | api/v1/attachments/{attachment}/download | api.v1.attachments.download | FireflyIII\Api\V1\Controllers\Models\Attachment\ShowController@download |  |
| POST | api/v1/attachments/{attachment}/upload | api.v1.attachments.upload | FireflyIII\Api\V1\Controllers\Models\Attachment\StoreController@upload |  |
| GET / HEAD | api/v1/autocomplete/accounts | api.v1.autocomplete.accounts | FireflyIII\Api\V1\Controllers\Autocomplete\AccountController@accounts |  |
| GET / HEAD | api/v1/autocomplete/bills | api.v1.autocomplete.bills | FireflyIII\Api\V1\Controllers\Autocomplete\BillController@bills |  |
| GET / HEAD | api/v1/autocomplete/budgets | api.v1.autocomplete.budgets | FireflyIII\Api\V1\Controllers\Autocomplete\BudgetController@budgets |  |
| GET / HEAD | api/v1/autocomplete/categories | api.v1.autocomplete.categories | FireflyIII\Api\V1\Controllers\Autocomplete\CategoryController@categories |  |
| GET / HEAD | api/v1/autocomplete/currencies | api.v1.autocomplete.currencies | FireflyIII\Api\V1\Controllers\Autocomplete\CurrencyController@currencies |  |
| GET / HEAD | api/v1/autocomplete/currencies-with-code | api.v1.autocomplete.currencies-with-code | FireflyIII\Api\V1\Controllers\Autocomplete\CurrencyController@currenciesWithCode |  |
| GET / HEAD | api/v1/autocomplete/object-groups | api.v1.autocomplete.object-groups | FireflyIII\Api\V1\Controllers\Autocomplete\ObjectGroupController@objectGroups |  |
| GET / HEAD | api/v1/autocomplete/piggy-banks | api.v1.autocomplete.piggy-banks | FireflyIII\Api\V1\Controllers\Autocomplete\PiggyBankController@piggyBanks |  |
| GET / HEAD | api/v1/autocomplete/piggy-banks-with-balance | api.v1.autocomplete.piggy-banks-with-balance | FireflyIII\Api\V1\Controllers\Autocomplete\PiggyBankController@piggyBanksWithBalance |  |
| GET / HEAD | api/v1/autocomplete/recurring | api.v1.autocomplete.recurring | FireflyIII\Api\V1\Controllers\Autocomplete\RecurrenceController@recurring |  |
| GET / HEAD | api/v1/autocomplete/rule-groups | api.v1.autocomplete.rule-groups | FireflyIII\Api\V1\Controllers\Autocomplete\RuleGroupController@ruleGroups |  |
| GET / HEAD | api/v1/autocomplete/rules | api.v1.autocomplete.rules | FireflyIII\Api\V1\Controllers\Autocomplete\RuleController@rules |  |
| GET / HEAD | api/v1/autocomplete/tags | api.v1.autocomplete.tags | FireflyIII\Api\V1\Controllers\Autocomplete\TagController@tags |  |
| GET / HEAD | api/v1/autocomplete/transaction-types | api.v1.autocomplete.transaction-types | FireflyIII\Api\V1\Controllers\Autocomplete\TransactionTypeController@transactionTypes |  |
| GET / HEAD | api/v1/autocomplete/transactions | api.v1.autocomplete.transactions | FireflyIII\Api\V1\Controllers\Autocomplete\TransactionController@transactions |  |
| GET / HEAD | api/v1/autocomplete/transactions-with-id | api.v1.autocomplete.transactions-with-id | FireflyIII\Api\V1\Controllers\Autocomplete\TransactionController@transactionsWithID |  |
| GET / HEAD | api/v1/available-budgets | api.v1.available-budgets.index | FireflyIII\Api\V1\Controllers\Models\AvailableBudget\ShowController@index |  |
| GET / HEAD | api/v1/available-budgets/{availableBudget} | api.v1.available-budgets.show | FireflyIII\Api\V1\Controllers\Models\AvailableBudget\ShowController@show |  |
| GET / HEAD | api/v1/bills | api.v1.bills.index | FireflyIII\Api\V1\Controllers\Models\Bill\ShowController@index |  |
| POST | api/v1/bills | api.v1.bills.store | FireflyIII\Api\V1\Controllers\Models\Bill\StoreController@store |  |
| GET / HEAD | api/v1/bills/{bill} | api.v1.bills.show | FireflyIII\Api\V1\Controllers\Models\Bill\ShowController@show |  |
| PUT | api/v1/bills/{bill} | api.v1.bills.update | FireflyIII\Api\V1\Controllers\Models\Bill\UpdateController@update |  |
| DELETE | api/v1/bills/{bill} | api.v1.bills.delete | FireflyIII\Api\V1\Controllers\Models\Bill\DestroyController@destroy |  |
| GET / HEAD | api/v1/bills/{bill}/attachments | api.v1.bills.attachments | FireflyIII\Api\V1\Controllers\Models\Bill\ListController@attachments |  |
| GET / HEAD | api/v1/bills/{bill}/rules | api.v1.bills.rules | FireflyIII\Api\V1\Controllers\Models\Bill\ListController@rules |  |
| GET / HEAD | api/v1/bills/{bill}/transactions | api.v1.bills.transactions | FireflyIII\Api\V1\Controllers\Models\Bill\ListController@transactions |  |
| GET / HEAD | api/v1/budget-limits | api.v1.budget-limits.index | FireflyIII\Api\V1\Controllers\Models\BudgetLimit\ShowController@indexAll |  |
| GET / HEAD | api/v1/budgets | api.v1.budgets.index | FireflyIII\Api\V1\Controllers\Models\Budget\ShowController@index |  |
| POST | api/v1/budgets | api.v1.budgets.store | FireflyIII\Api\V1\Controllers\Models\Budget\StoreController@store |  |
| GET / HEAD | api/v1/budgets/transactions-without-budget | api.v1.budgets.without-budget | FireflyIII\Api\V1\Controllers\Models\Budget\ListController@withoutBudget |  |
| GET / HEAD | api/v1/budgets/{budget} | api.v1.budgets.show | FireflyIII\Api\V1\Controllers\Models\Budget\ShowController@show |  |
| PUT | api/v1/budgets/{budget} | api.v1.budgets.update | FireflyIII\Api\V1\Controllers\Models\Budget\UpdateController@update |  |
| DELETE | api/v1/budgets/{budget} | api.v1.budgets.delete | FireflyIII\Api\V1\Controllers\Models\Budget\DestroyController@destroy |  |
| GET / HEAD | api/v1/budgets/{budget}/attachments | api.v1.budgets.attachments | FireflyIII\Api\V1\Controllers\Models\Budget\ListController@attachments |  |
| GET / HEAD | api/v1/budgets/{budget}/limits | api.v1.budgets.limits.index | FireflyIII\Api\V1\Controllers\Models\BudgetLimit\ShowController@index |  |
| POST | api/v1/budgets/{budget}/limits | api.v1.budgets.limits.store | FireflyIII\Api\V1\Controllers\Models\BudgetLimit\StoreController@store |  |
| GET / HEAD | api/v1/budgets/{budget}/limits/{budgetLimit} | api.v1.budgets.limits.show | FireflyIII\Api\V1\Controllers\Models\BudgetLimit\ShowController@show |  |
| PUT | api/v1/budgets/{budget}/limits/{budgetLimit} | api.v1.budgets.limits.update | FireflyIII\Api\V1\Controllers\Models\BudgetLimit\UpdateController@update |  |
| DELETE | api/v1/budgets/{budget}/limits/{budgetLimit} | api.v1.budgets.limits.delete | FireflyIII\Api\V1\Controllers\Models\BudgetLimit\DestroyController@destroy |  |
| GET / HEAD | api/v1/budgets/{budget}/limits/{budgetLimit}/transactions | api.v1.budgets.limits.transactions | FireflyIII\Api\V1\Controllers\Models\BudgetLimit\ListController@transactions |  |
| GET / HEAD | api/v1/budgets/{budget}/transactions | api.v1.budgets.transactions | FireflyIII\Api\V1\Controllers\Models\Budget\ListController@transactions |  |
| GET / HEAD | api/v1/categories | api.v1.categories.index | FireflyIII\Api\V1\Controllers\Models\Category\ShowController@index |  |
| POST | api/v1/categories | api.v1.categories.store | FireflyIII\Api\V1\Controllers\Models\Category\StoreController@store |  |
| GET / HEAD | api/v1/categories/{category} | api.v1.categories.show | FireflyIII\Api\V1\Controllers\Models\Category\ShowController@show |  |
| PUT | api/v1/categories/{category} | api.v1.categories.update | FireflyIII\Api\V1\Controllers\Models\Category\UpdateController@update |  |
| DELETE | api/v1/categories/{category} | api.v1.categories.delete | FireflyIII\Api\V1\Controllers\Models\Category\DestroyController@destroy |  |
| GET / HEAD | api/v1/categories/{category}/attachments | api.v1.categories.attachments | FireflyIII\Api\V1\Controllers\Models\Category\ListController@attachments |  |
| GET / HEAD | api/v1/categories/{category}/transactions | api.v1.categories.transactions | FireflyIII\Api\V1\Controllers\Models\Category\ListController@transactions |  |
| GET / HEAD | api/v1/chart/account/overview | api.v1.chart.account.overview | FireflyIII\Api\V1\Controllers\Chart\AccountController@overview |  |
| GET / HEAD | api/v1/chart/balance/balance | api.v1.chart.balance.balance | FireflyIII\Api\V1\Controllers\Chart\BalanceController@balance |  |
| GET / HEAD | api/v1/chart/budget/overview | api.v1.chart.budget.overview | FireflyIII\Api\V1\Controllers\Chart\BudgetController@overview |  |
| GET / HEAD | api/v1/chart/category/overview | api.v1.chart.category.overview | FireflyIII\Api\V1\Controllers\Chart\CategoryController@overview |  |
| GET / HEAD | api/v1/configuration | api.v1.configuration.index | FireflyIII\Api\V1\Controllers\System\ConfigurationController@index |  |
| PUT | api/v1/configuration/{dynamicConfigKey} | api.v1.configuration.update | FireflyIII\Api\V1\Controllers\System\ConfigurationController@update |  |
| GET / HEAD | api/v1/configuration/{eitherConfigKey} | api.v1.configuration.show | FireflyIII\Api\V1\Controllers\System\ConfigurationController@show |  |
| GET / HEAD | api/v1/cron/{cliToken} | api.v1.cron.index | FireflyIII\Api\V1\Controllers\System\CronController@cron |  |
| GET / HEAD | api/v1/currencies | api.v1.currencies.index | FireflyIII\Api\V1\Controllers\Models\TransactionCurrency\ShowController@index |  |
| POST | api/v1/currencies | api.v1.currencies.store | FireflyIII\Api\V1\Controllers\Models\TransactionCurrency\StoreController@store |  |
| GET / HEAD | api/v1/currencies/default | api.v1.currencies.show.default | FireflyIII\Api\V1\Controllers\Models\TransactionCurrency\ShowController@showPrimary |  |
| GET / HEAD | api/v1/currencies/primary | api.v1.currencies.show.primary | FireflyIII\Api\V1\Controllers\Models\TransactionCurrency\ShowController@showPrimary |  |
| PUT | api/v1/currencies/{currency_code?} | api.v1.currencies.update | FireflyIII\Api\V1\Controllers\Models\TransactionCurrency\UpdateController@update |  |
| GET / HEAD | api/v1/currencies/{currency_code} | api.v1.currencies.show | FireflyIII\Api\V1\Controllers\Models\TransactionCurrency\ShowController@show |  |
| DELETE | api/v1/currencies/{currency_code} | api.v1.currencies.delete | FireflyIII\Api\V1\Controllers\Models\TransactionCurrency\DestroyController@destroy |  |
| GET / HEAD | api/v1/currencies/{currency_code}/accounts | api.v1.currencies.accounts | FireflyIII\Api\V1\Controllers\Models\TransactionCurrency\ListController@accounts |  |
| GET / HEAD | api/v1/currencies/{currency_code}/available-budgets | api.v1.currencies.available-budgets | FireflyIII\Api\V1\Controllers\Models\TransactionCurrency\ListController@availableBudgets |  |
| GET / HEAD | api/v1/currencies/{currency_code}/bills | api.v1.currencies.bills | FireflyIII\Api\V1\Controllers\Models\TransactionCurrency\ListController@bills |  |
| GET / HEAD | api/v1/currencies/{currency_code}/budget-limits | api.v1.currencies.budget-limits | FireflyIII\Api\V1\Controllers\Models\TransactionCurrency\ListController@budgetLimits |  |
| GET / HEAD | api/v1/currencies/{currency_code}/cer | api.v1.currencies.cer | FireflyIII\Api\V1\Controllers\Models\TransactionCurrency\ListController@cer |  |
| POST | api/v1/currencies/{currency_code}/disable | api.v1.currencies.disable | FireflyIII\Api\V1\Controllers\Models\TransactionCurrency\UpdateController@disable |  |
| POST | api/v1/currencies/{currency_code}/enable | api.v1.currencies.enable | FireflyIII\Api\V1\Controllers\Models\TransactionCurrency\UpdateController@enable |  |
| POST | api/v1/currencies/{currency_code}/primary | api.v1.currencies.update.primary | FireflyIII\Api\V1\Controllers\Models\TransactionCurrency\UpdateController@makePrimary |  |
| GET / HEAD | api/v1/currencies/{currency_code}/recurrences | api.v1.currencies.recurrences | FireflyIII\Api\V1\Controllers\Models\TransactionCurrency\ListController@recurrences |  |
| GET / HEAD | api/v1/currencies/{currency_code}/rules | api.v1.currencies.rules | FireflyIII\Api\V1\Controllers\Models\TransactionCurrency\ListController@rules |  |
| GET / HEAD | api/v1/currencies/{currency_code}/transactions | api.v1.currencies.transactions | FireflyIII\Api\V1\Controllers\Models\TransactionCurrency\ListController@transactions |  |
| POST | api/v1/data/bulk/transactions | api.v1.data.bulk.transactions | FireflyIII\Api\V1\Controllers\Data\Bulk\TransactionController@update |  |
| DELETE | api/v1/data/destroy | api.v1.data.destroy | FireflyIII\Api\V1\Controllers\Data\DestroyController@destroy |  |
| GET / HEAD | api/v1/data/export/accounts | api.v1.data.export.accounts | FireflyIII\Api\V1\Controllers\Data\Export\ExportController@accounts |  |
| GET / HEAD | api/v1/data/export/bills | api.v1.data.export.bills | FireflyIII\Api\V1\Controllers\Data\Export\ExportController@bills |  |
| GET / HEAD | api/v1/data/export/budgets | api.v1.data.export.budgets | FireflyIII\Api\V1\Controllers\Data\Export\ExportController@budgets |  |
| GET / HEAD | api/v1/data/export/categories | api.v1.data.export.categories | FireflyIII\Api\V1\Controllers\Data\Export\ExportController@categories |  |
| GET / HEAD | api/v1/data/export/piggy-banks | api.v1.data.export.piggy-banks | FireflyIII\Api\V1\Controllers\Data\Export\ExportController@piggyBanks |  |
| GET / HEAD | api/v1/data/export/recurring | api.v1.data.export.recurring | FireflyIII\Api\V1\Controllers\Data\Export\ExportController@recurring |  |
| GET / HEAD | api/v1/data/export/rules | api.v1.data.export.rules | FireflyIII\Api\V1\Controllers\Data\Export\ExportController@rules |  |
| GET / HEAD | api/v1/data/export/subscriptions | api.v1.data.export.subscriptions | FireflyIII\Api\V1\Controllers\Data\Export\ExportController@bills |  |
| GET / HEAD | api/v1/data/export/tags | api.v1.data.export.tags | FireflyIII\Api\V1\Controllers\Data\Export\ExportController@tags |  |
| GET / HEAD | api/v1/data/export/transactions | api.v1.data.export.transactions | FireflyIII\Api\V1\Controllers\Data\Export\ExportController@transactions |  |
| DELETE | api/v1/data/purge | api.v1.data.purge | FireflyIII\Api\V1\Controllers\Data\PurgeController@purge |  |
| GET / HEAD | api/v1/exchange-rates | api.v1.exchange-rates.index | FireflyIII\Api\V1\Controllers\Models\CurrencyExchangeRate\IndexController@index |  |
| POST | api/v1/exchange-rates | api.v1.exchange-rates.store | FireflyIII\Api\V1\Controllers\Models\CurrencyExchangeRate\StoreController@store |  |
| POST | api/v1/exchange-rates/by-currencies/{fromCurrencyCode}/{toCurrencyCode} | api.v1.exchange-rates.store.by-currencies | FireflyIII\Api\V1\Controllers\Models\CurrencyExchangeRate\StoreController@storeByCurrencies |  |
| POST | api/v1/exchange-rates/by-date/{date} | api.v1.exchange-rates.store.by-date | FireflyIII\Api\V1\Controllers\Models\CurrencyExchangeRate\StoreController@storeByDate |  |
| GET / HEAD | api/v1/exchange-rates/{fromCurrencyCode}/{toCurrencyCode} | api.v1.exchange-rates.show | FireflyIII\Api\V1\Controllers\Models\CurrencyExchangeRate\ShowController@show |  |
| DELETE | api/v1/exchange-rates/{fromCurrencyCode}/{toCurrencyCode} | api.v1.exchange-rates.destroy | FireflyIII\Api\V1\Controllers\Models\CurrencyExchangeRate\DestroyController@destroy |  |
| GET / HEAD | api/v1/exchange-rates/{fromCurrencyCode}/{toCurrencyCode}/{date} | api.v1.exchange-rates.show.by-date | FireflyIII\Api\V1\Controllers\Models\CurrencyExchangeRate\ShowController@showSingleByDate |  |
| DELETE | api/v1/exchange-rates/{fromCurrencyCode}/{toCurrencyCode}/{date} | api.v1.exchange-rates.destroy.by-date | FireflyIII\Api\V1\Controllers\Models\CurrencyExchangeRate\DestroyController@destroySingleByDate |  |
| PUT | api/v1/exchange-rates/{fromCurrencyCode}/{toCurrencyCode}/{date} | api.v1.exchange-rates.update.by-date | FireflyIII\Api\V1\Controllers\Models\CurrencyExchangeRate\UpdateController@updateByDate |  |
| GET / HEAD | api/v1/exchange-rates/{userGroupExchangeRate} | api.v1.exchange-rates.show.single | FireflyIII\Api\V1\Controllers\Models\CurrencyExchangeRate\ShowController@showSingleById |  |
| DELETE | api/v1/exchange-rates/{userGroupExchangeRate} | api.v1.exchange-rates.destroy.single | FireflyIII\Api\V1\Controllers\Models\CurrencyExchangeRate\DestroyController@destroySingleById |  |
| PUT | api/v1/exchange-rates/{userGroupExchangeRate} | api.v1.exchange-rates.update | FireflyIII\Api\V1\Controllers\Models\CurrencyExchangeRate\UpdateController@updateById |  |
| GET / HEAD | api/v1/insight/expense/asset | api.v1.insight.expense.asset | FireflyIII\Api\V1\Controllers\Insight\Expense\AccountController@asset |  |
| GET / HEAD | api/v1/insight/expense/bill | api.v1.insight.expense.bill | FireflyIII\Api\V1\Controllers\Insight\Expense\BillController@bill |  |
| GET / HEAD | api/v1/insight/expense/budget | api.v1.insight.expense.budget | FireflyIII\Api\V1\Controllers\Insight\Expense\BudgetController@budget |  |
| GET / HEAD | api/v1/insight/expense/category | api.v1.insight.expense.category | FireflyIII\Api\V1\Controllers\Insight\Expense\CategoryController@category |  |
| GET / HEAD | api/v1/insight/expense/expense | api.v1.insight.expense.expense | FireflyIII\Api\V1\Controllers\Insight\Expense\AccountController@expense |  |
| GET / HEAD | api/v1/insight/expense/no-bill | api.v1.insight.expense.no-bill | FireflyIII\Api\V1\Controllers\Insight\Expense\BillController@noBill |  |
| GET / HEAD | api/v1/insight/expense/no-budget | api.v1.insight.expense.no-budget | FireflyIII\Api\V1\Controllers\Insight\Expense\BudgetController@noBudget |  |
| GET / HEAD | api/v1/insight/expense/no-category | api.v1.insight.expense.no-category | FireflyIII\Api\V1\Controllers\Insight\Expense\CategoryController@noCategory |  |
| GET / HEAD | api/v1/insight/expense/no-tag | api.v1.insight.expense.no-tag | FireflyIII\Api\V1\Controllers\Insight\Expense\TagController@noTag |  |
| GET / HEAD | api/v1/insight/expense/tag | api.v1.insight.expense.tag | FireflyIII\Api\V1\Controllers\Insight\Expense\TagController@tag |  |
| GET / HEAD | api/v1/insight/expense/total | api.v1.insight.expense.total | FireflyIII\Api\V1\Controllers\Insight\Expense\PeriodController@total |  |
| GET / HEAD | api/v1/insight/income/asset | api.v1.insight.income.asset | FireflyIII\Api\V1\Controllers\Insight\Income\AccountController@asset |  |
| GET / HEAD | api/v1/insight/income/category | api.v1.insight.income.category | FireflyIII\Api\V1\Controllers\Insight\Income\CategoryController@category |  |
| GET / HEAD | api/v1/insight/income/no-category | api.v1.insight.income.no-category | FireflyIII\Api\V1\Controllers\Insight\Income\CategoryController@noCategory |  |
| GET / HEAD | api/v1/insight/income/no-tag | api.v1.insight.income.no-tag | FireflyIII\Api\V1\Controllers\Insight\Income\TagController@noTag |  |
| GET / HEAD | api/v1/insight/income/revenue | api.v1.insight.income.revenue | FireflyIII\Api\V1\Controllers\Insight\Income\AccountController@revenue |  |
| GET / HEAD | api/v1/insight/income/tag | api.v1.insight.income.tag | FireflyIII\Api\V1\Controllers\Insight\Income\TagController@tag |  |
| GET / HEAD | api/v1/insight/income/total | api.v1.insight.income.total | FireflyIII\Api\V1\Controllers\Insight\Income\PeriodController@total |  |
| GET / HEAD | api/v1/insight/transfer/asset | api.v1.insight.transfer.asset | FireflyIII\Api\V1\Controllers\Insight\Transfer\AccountController@asset |  |
| GET / HEAD | api/v1/insight/transfer/category | api.v1.insight.transfer.category | FireflyIII\Api\V1\Controllers\Insight\Transfer\CategoryController@category |  |
| GET / HEAD | api/v1/insight/transfer/no-category | api.v1.insight.transfer.no-category | FireflyIII\Api\V1\Controllers\Insight\Transfer\CategoryController@noCategory |  |
| GET / HEAD | api/v1/insight/transfer/no-tag | api.v1.insight.transfer.no-tag | FireflyIII\Api\V1\Controllers\Insight\Transfer\TagController@noTag |  |
| GET / HEAD | api/v1/insight/transfer/tag | api.v1.insight.transfer.tag | FireflyIII\Api\V1\Controllers\Insight\Transfer\TagController@tag |  |
| GET / HEAD | api/v1/insight/transfer/total | api.v1.insight.transfer.total | FireflyIII\Api\V1\Controllers\Insight\Transfer\PeriodController@total |  |
| GET / HEAD | api/v1/link-types | api.v1.link-types.index | FireflyIII\Api\V1\Controllers\Models\TransactionLinkType\ShowController@index |  |
| POST | api/v1/link-types | api.v1.link-types.store | FireflyIII\Api\V1\Controllers\Models\TransactionLinkType\StoreController@store |  |
| GET / HEAD | api/v1/link-types/{linkType} | api.v1.link-types.show | FireflyIII\Api\V1\Controllers\Models\TransactionLinkType\ShowController@show |  |
| PUT | api/v1/link-types/{linkType} | api.v1.link-types.update | FireflyIII\Api\V1\Controllers\Models\TransactionLinkType\UpdateController@update |  |
| DELETE | api/v1/link-types/{linkType} | api.v1.link-types.delete | FireflyIII\Api\V1\Controllers\Models\TransactionLinkType\DestroyController@destroy |  |
| GET / HEAD | api/v1/link-types/{linkType}/transactions | api.v1.link-types.transactions | FireflyIII\Api\V1\Controllers\Models\TransactionLinkType\ListController@transactions |  |
| GET / HEAD | api/v1/object-groups | api.v1.object-groups.index | FireflyIII\Api\V1\Controllers\Models\ObjectGroup\ShowController@index |  |
| GET / HEAD | api/v1/object-groups/{objectGroup} | api.v1.object-groups.show | FireflyIII\Api\V1\Controllers\Models\ObjectGroup\ShowController@show |  |
| PUT | api/v1/object-groups/{objectGroup} | api.v1.object-groups.update | FireflyIII\Api\V1\Controllers\Models\ObjectGroup\UpdateController@update |  |
| DELETE | api/v1/object-groups/{objectGroup} | api.v1.object-groups.delete | FireflyIII\Api\V1\Controllers\Models\ObjectGroup\DestroyController@destroy |  |
| GET / HEAD | api/v1/object-groups/{objectGroup}/bills | api.v1.object-groups.bills | FireflyIII\Api\V1\Controllers\Models\ObjectGroup\ListController@bills |  |
| GET / HEAD | api/v1/object-groups/{objectGroup}/piggy-banks | api.v1.object-groups.piggy-banks | FireflyIII\Api\V1\Controllers\Models\ObjectGroup\ListController@piggyBanks |  |
| GET / HEAD | api/v1/piggy-banks | api.v1.piggy-banks.index | FireflyIII\Api\V1\Controllers\Models\PiggyBank\ShowController@index |  |
| POST | api/v1/piggy-banks | api.v1.piggy-banks.store | FireflyIII\Api\V1\Controllers\Models\PiggyBank\StoreController@store |  |
| GET / HEAD | api/v1/piggy-banks/{piggyBank} | api.v1.piggy-banks.show | FireflyIII\Api\V1\Controllers\Models\PiggyBank\ShowController@show |  |
| PUT | api/v1/piggy-banks/{piggyBank} | api.v1.piggy-banks.update | FireflyIII\Api\V1\Controllers\Models\PiggyBank\UpdateController@update |  |
| DELETE | api/v1/piggy-banks/{piggyBank} | api.v1.piggy-banks.delete | FireflyIII\Api\V1\Controllers\Models\PiggyBank\DestroyController@destroy |  |
| GET / HEAD | api/v1/piggy-banks/{piggyBank}/accounts | api.v1.piggy-banks.accounts | FireflyIII\Api\V1\Controllers\Models\PiggyBank\ListController@accounts |  |
| GET / HEAD | api/v1/piggy-banks/{piggyBank}/attachments | api.v1.piggy-banks.attachments | FireflyIII\Api\V1\Controllers\Models\PiggyBank\ListController@attachments |  |
| GET / HEAD | api/v1/piggy-banks/{piggyBank}/events | api.v1.piggy-banks.events | FireflyIII\Api\V1\Controllers\Models\PiggyBank\ListController@piggyBankEvents |  |
| GET / HEAD | api/v1/preferences | api.v1.preferences.index | FireflyIII\Api\V1\Controllers\User\PreferencesController@index |  |
| POST | api/v1/preferences | api.v1.preferences.store | FireflyIII\Api\V1\Controllers\User\PreferencesController@store |  |
| GET / HEAD | api/v1/preferences/{preference} | api.v1.preferences.show | FireflyIII\Api\V1\Controllers\User\PreferencesController@show |  |
| PUT | api/v1/preferences/{preference} | api.v1.preferences.update | FireflyIII\Api\V1\Controllers\User\PreferencesController@update |  |
| GET / HEAD | api/v1/recurrences | api.v1.recurrences.index | FireflyIII\Api\V1\Controllers\Models\Recurrence\ShowController@index |  |
| POST | api/v1/recurrences | api.v1.recurrences.store | FireflyIII\Api\V1\Controllers\Models\Recurrence\StoreController@store |  |
| GET / HEAD | api/v1/recurrences/{recurrence} | api.v1.recurrences.show | FireflyIII\Api\V1\Controllers\Models\Recurrence\ShowController@show |  |
| PUT | api/v1/recurrences/{recurrence} | api.v1.recurrences.update | FireflyIII\Api\V1\Controllers\Models\Recurrence\UpdateController@update |  |
| DELETE | api/v1/recurrences/{recurrence} | api.v1.recurrences.delete | FireflyIII\Api\V1\Controllers\Models\Recurrence\DestroyController@destroy |  |
| GET / HEAD | api/v1/recurrences/{recurrence}/transactions | api.v1.recurrences.transactions | FireflyIII\Api\V1\Controllers\Models\Recurrence\ListController@transactions |  |
| GET / HEAD | api/v1/rule-groups | api.v1.rule-groups.index | FireflyIII\Api\V1\Controllers\Models\RuleGroup\ShowController@index |  |
| POST | api/v1/rule-groups | api.v1.rule-groups.store | FireflyIII\Api\V1\Controllers\Models\RuleGroup\StoreController@store |  |
| GET / HEAD | api/v1/rule-groups/{ruleGroup} | api.v1.rule-groups.show | FireflyIII\Api\V1\Controllers\Models\RuleGroup\ShowController@show |  |
| PUT | api/v1/rule-groups/{ruleGroup} | api.v1.rule-groups.update | FireflyIII\Api\V1\Controllers\Models\RuleGroup\UpdateController@update |  |
| DELETE | api/v1/rule-groups/{ruleGroup} | api.v1.rule-groups.delete | FireflyIII\Api\V1\Controllers\Models\RuleGroup\DestroyController@destroy |  |
| GET / HEAD | api/v1/rule-groups/{ruleGroup}/rules | api.v1.rule-groups.rules | FireflyIII\Api\V1\Controllers\Models\RuleGroup\ListController@rules |  |
| GET / HEAD | api/v1/rule-groups/{ruleGroup}/test | api.v1.rule-groups.test | FireflyIII\Api\V1\Controllers\Models\RuleGroup\TriggerController@testGroup |  |
| POST | api/v1/rule-groups/{ruleGroup}/trigger | api.v1.rule-groups.trigger | FireflyIII\Api\V1\Controllers\Models\RuleGroup\TriggerController@triggerGroup |  |
| GET / HEAD | api/v1/rules | api.v1.rules.index | FireflyIII\Api\V1\Controllers\Models\Rule\ShowController@index |  |
| POST | api/v1/rules | api.v1.rules.store | FireflyIII\Api\V1\Controllers\Models\Rule\StoreController@store |  |
| GET / HEAD | api/v1/rules/validate-expression | api.v1.rules.validate | FireflyIII\Api\V1\Controllers\Models\Rule\ExpressionController@validateExpression |  |
| GET / HEAD | api/v1/rules/{rule} | api.v1.rules.show | FireflyIII\Api\V1\Controllers\Models\Rule\ShowController@show |  |
| PUT | api/v1/rules/{rule} | api.v1.rules.update | FireflyIII\Api\V1\Controllers\Models\Rule\UpdateController@update |  |
| DELETE | api/v1/rules/{rule} | api.v1.rules.delete | FireflyIII\Api\V1\Controllers\Models\Rule\DestroyController@destroy |  |
| GET / HEAD | api/v1/rules/{rule}/test | api.v1.rules.test | FireflyIII\Api\V1\Controllers\Models\Rule\TriggerController@testRule |  |
| POST | api/v1/rules/{rule}/trigger | api.v1.rules.trigger | FireflyIII\Api\V1\Controllers\Models\Rule\TriggerController@triggerRule |  |
| GET / HEAD | api/v1/search/accounts | api.v1.search.accounts | FireflyIII\Api\V1\Controllers\Search\AccountController@search |  |
| GET / HEAD | api/v1/search/transactions | api.v1.search.transactions | FireflyIII\Api\V1\Controllers\Search\TransactionController@search |  |
| GET / HEAD | api/v1/subscriptions | api.v1.subscriptions.index | FireflyIII\Api\V1\Controllers\Models\Bill\ShowController@index |  |
| POST | api/v1/subscriptions | api.v1.subscriptions.store | FireflyIII\Api\V1\Controllers\Models\Bill\StoreController@store |  |
| GET / HEAD | api/v1/subscriptions/{bill} | api.v1.subscriptions.show | FireflyIII\Api\V1\Controllers\Models\Bill\ShowController@show |  |
| PUT | api/v1/subscriptions/{bill} | api.v1.subscriptions.update | FireflyIII\Api\V1\Controllers\Models\Bill\UpdateController@update |  |
| DELETE | api/v1/subscriptions/{bill} | api.v1.subscriptions.delete | FireflyIII\Api\V1\Controllers\Models\Bill\DestroyController@destroy |  |
| GET / HEAD | api/v1/subscriptions/{bill}/attachments | api.v1.subscriptions.attachments | FireflyIII\Api\V1\Controllers\Models\Bill\ListController@attachments |  |
| GET / HEAD | api/v1/subscriptions/{bill}/rules | api.v1.subscriptions.rules | FireflyIII\Api\V1\Controllers\Models\Bill\ListController@rules |  |
| GET / HEAD | api/v1/subscriptions/{bill}/transactions | api.v1.subscriptions.transactions | FireflyIII\Api\V1\Controllers\Models\Bill\ListController@transactions |  |
| GET / HEAD | api/v1/summary/basic | api.v1.summary.basic | FireflyIII\Api\V1\Controllers\Summary\BasicController@basic |  |
| GET / HEAD | api/v1/tags | api.v1.tags.index | FireflyIII\Api\V1\Controllers\Models\Tag\ShowController@index |  |
| POST | api/v1/tags | api.v1.tags.store | FireflyIII\Api\V1\Controllers\Models\Tag\StoreController@store |  |
| GET / HEAD | api/v1/tags/{tagOrId} | api.v1.tags.show | FireflyIII\Api\V1\Controllers\Models\Tag\ShowController@show |  |
| PUT | api/v1/tags/{tagOrId} | api.v1.tags.update | FireflyIII\Api\V1\Controllers\Models\Tag\UpdateController@update |  |
| DELETE | api/v1/tags/{tagOrId} | api.v1.tags.delete | FireflyIII\Api\V1\Controllers\Models\Tag\DestroyController@destroy |  |
| GET / HEAD | api/v1/tags/{tagOrId}/attachments | api.v1.tags.attachments | FireflyIII\Api\V1\Controllers\Models\Tag\ListController@attachments |  |
| GET / HEAD | api/v1/tags/{tagOrId}/transactions | api.v1.tags.transactions | FireflyIII\Api\V1\Controllers\Models\Tag\ListController@transactions |  |
| GET / HEAD | api/v1/transaction-journals/{tj} | api.v1.transaction-journals.show | FireflyIII\Api\V1\Controllers\Models\Transaction\ShowController@showJournal |  |
| DELETE | api/v1/transaction-journals/{tj} | api.v1.transaction-journals.delete | FireflyIII\Api\V1\Controllers\Models\Transaction\DestroyController@destroyJournal |  |
| GET / HEAD | api/v1/transaction-journals/{tj}/links | api.v1.transaction-journals.transaction-links | FireflyIII\Api\V1\Controllers\Models\Transaction\ListController@transactionLinks |  |
| GET / HEAD | api/v1/transaction-links | api.v1.transaction-links.index | FireflyIII\Api\V1\Controllers\Models\TransactionLink\ShowController@index |  |
| POST | api/v1/transaction-links | api.v1.transaction-links.store | FireflyIII\Api\V1\Controllers\Models\TransactionLink\StoreController@store |  |
| GET / HEAD | api/v1/transaction-links/{journalLink} | api.v1.transaction-links.show | FireflyIII\Api\V1\Controllers\Models\TransactionLink\ShowController@show |  |
| PUT | api/v1/transaction-links/{journalLink} | api.v1.transaction-links.update | FireflyIII\Api\V1\Controllers\Models\TransactionLink\UpdateController@update |  |
| DELETE | api/v1/transaction-links/{journalLink} | api.v1.transaction-links.delete | FireflyIII\Api\V1\Controllers\Models\TransactionLink\DestroyController@destroy |  |
| GET / HEAD | api/v1/transactions | api.v1.transactions.index | FireflyIII\Api\V1\Controllers\Models\Transaction\ShowController@index |  |
| POST | api/v1/transactions | api.v1.transactions.store | FireflyIII\Api\V1\Controllers\Models\Transaction\StoreController@store |  |
| GET / HEAD | api/v1/transactions/{transactionGroup} | api.v1.transactions.show | FireflyIII\Api\V1\Controllers\Models\Transaction\ShowController@show |  |
| PUT | api/v1/transactions/{transactionGroup} | api.v1.transactions.update | FireflyIII\Api\V1\Controllers\Models\Transaction\UpdateController@update |  |
| DELETE | api/v1/transactions/{transactionGroup} | api.v1.transactions.delete | FireflyIII\Api\V1\Controllers\Models\Transaction\DestroyController@destroy |  |
| GET / HEAD | api/v1/transactions/{transactionGroup}/attachments | api.v1.transactions.attachments | FireflyIII\Api\V1\Controllers\Models\Transaction\ListController@attachments |  |
| GET / HEAD | api/v1/transactions/{transactionGroup}/piggy-bank-events | api.v1.transactions.piggy-bank-events | FireflyIII\Api\V1\Controllers\Models\Transaction\ListController@piggyBankEvents |  |
| GET / HEAD | api/v1/user-groups | api.v1.user-groups.index | FireflyIII\Api\V1\Controllers\Models\UserGroup\IndexController@index |  |
| GET / HEAD | api/v1/user-groups/{userGroup} | api.v1.user-groups.show | FireflyIII\Api\V1\Controllers\Models\UserGroup\ShowController@show |  |
| PUT | api/v1/user-groups/{userGroup} | api.v1.user-groups.update | FireflyIII\Api\V1\Controllers\Models\UserGroup\UpdateController@update |  |
| GET / HEAD | api/v1/users | api.v1.users.index | FireflyIII\Api\V1\Controllers\System\UserController@index |  |
| POST | api/v1/users | api.v1.users.store | FireflyIII\Api\V1\Controllers\System\UserController@store |  |
| GET / HEAD | api/v1/users/{user} | api.v1.users.show | FireflyIII\Api\V1\Controllers\System\UserController@show |  |
| PUT | api/v1/users/{user} | api.v1.users.update | FireflyIII\Api\V1\Controllers\System\UserController@update |  |
| DELETE | api/v1/users/{user} | api.v1.users.delete | FireflyIII\Api\V1\Controllers\System\UserController@destroy |  |
| GET / HEAD | api/v1/webhooks | api.v1.webhooks.index | FireflyIII\Api\V1\Controllers\Webhook\ShowController@index |  |
| POST | api/v1/webhooks | api.v1.webhooks.store | FireflyIII\Api\V1\Controllers\Webhook\StoreController@store |  |
| GET / HEAD | api/v1/webhooks/{webhook} | api.v1.webhooks.show | FireflyIII\Api\V1\Controllers\Webhook\ShowController@show |  |
| PUT | api/v1/webhooks/{webhook} | api.v1.webhooks.update | FireflyIII\Api\V1\Controllers\Webhook\UpdateController@update |  |
| DELETE | api/v1/webhooks/{webhook} | api.v1.webhooks.destroy | FireflyIII\Api\V1\Controllers\Webhook\DestroyController@destroy |  |
| GET / HEAD | api/v1/webhooks/{webhook}/messages | api.v1.webhooks.messages.index | FireflyIII\Api\V1\Controllers\Webhook\MessageController@index |  |
| GET / HEAD | api/v1/webhooks/{webhook}/messages/{webhookMessage} | api.v1.webhooks.messages.show | FireflyIII\Api\V1\Controllers\Webhook\MessageController@show |  |
| DELETE | api/v1/webhooks/{webhook}/messages/{webhookMessage} | api.v1.webhooks.messages.destroy | FireflyIII\Api\V1\Controllers\Webhook\DestroyController@destroyMessage |  |
| GET / HEAD | api/v1/webhooks/{webhook}/messages/{webhookMessage}/attempts | api.v1.webhooks.attempts.index | FireflyIII\Api\V1\Controllers\Webhook\AttemptController@index |  |
| GET / HEAD | api/v1/webhooks/{webhook}/messages/{webhookMessage}/attempts/{webhookAttempt} | api.v1.webhooks.attempts.show | FireflyIII\Api\V1\Controllers\Webhook\AttemptController@show |  |
| DELETE | api/v1/webhooks/{webhook}/messages/{webhookMessage}/attempts/{webhookAttempt} | api.v1.webhooks.attempts.destroy | FireflyIII\Api\V1\Controllers\Webhook\DestroyController@destroyAttempt |  |
| POST | api/v1/webhooks/{webhook}/submit | api.v1.webhooks.submit | FireflyIII\Api\V1\Controllers\Webhook\SubmitController@submit |  |
| POST | api/v1/webhooks/{webhook}/trigger-transaction/{transactionGroup} | api.v1.webhooks.trigger-transaction | FireflyIII\Api\V1\Controllers\Webhook\ShowController@triggerTransaction |  |
| GET / HEAD | attachments | attachments.index | FireflyIII\Http\Controllers\AttachmentController@index | attachments.delete, attachments.edit, attachments.index |
| GET / HEAD | attachments/delete/{attachment} | attachments.delete | FireflyIII\Http\Controllers\AttachmentController@delete | attachments.delete, attachments.edit, attachments.index |
| POST | attachments/destroy/{attachment} | attachments.destroy | FireflyIII\Http\Controllers\AttachmentController@destroy | attachments.delete, attachments.edit, attachments.index |
| GET / HEAD | attachments/download/{attachment} | attachments.download | FireflyIII\Http\Controllers\AttachmentController@download | attachments.delete, attachments.edit, attachments.index |
| GET / HEAD | attachments/edit/{attachment} | attachments.edit | FireflyIII\Http\Controllers\AttachmentController@edit | attachments.delete, attachments.edit, attachments.index |
| POST | attachments/update/{attachment} | attachments.update | FireflyIII\Http\Controllers\AttachmentController@update | attachments.delete, attachments.edit, attachments.index |
| GET / HEAD | attachments/view/{attachment} | attachments.view | FireflyIII\Http\Controllers\AttachmentController@view | attachments.delete, attachments.edit, attachments.index |
| GET / HEAD | bills | bills.index | FireflyIII\Http\Controllers\Bill\IndexController@index | bills.index |
| GET / HEAD | bills/create | bills.create | FireflyIII\Http\Controllers\Bill\CreateController@create | bills.create |
| GET / HEAD | bills/delete/{bill} | bills.delete | FireflyIII\Http\Controllers\Bill\DeleteController@delete | bills.delete |
| POST | bills/destroy/{bill} | bills.destroy | FireflyIII\Http\Controllers\Bill\DeleteController@destroy | bills.delete |
| GET / HEAD | bills/edit/{bill} | bills.edit | FireflyIII\Http\Controllers\Bill\EditController@edit | bills.edit |
| POST | bills/rescan/{bill} | bills.rescan | FireflyIII\Http\Controllers\Bill\ShowController@rescan | bills.show |
| POST | bills/set-order/{bill} | bills.set-order | FireflyIII\Http\Controllers\Bill\IndexController@setOrder | bills.index |
| GET / HEAD | bills/show/{bill} | bills.show | FireflyIII\Http\Controllers\Bill\ShowController@show | bills.show |
| POST | bills/store | bills.store | FireflyIII\Http\Controllers\Bill\CreateController@store | bills.create |
| POST | bills/update/{bill} | bills.update | FireflyIII\Http\Controllers\Bill\EditController@update | bills.edit |
| GET / HEAD | budget-limits/create/{budget}/{start_date}/{end_date} | budget-limits.create | FireflyIII\Http\Controllers\Budget\BudgetLimitController@create | budgets.budget-limits.create, budgets.budget-limits.edit, budgets.budget-limits.show |
| POST | budget-limits/delete/{budgetLimit} | budget-limits.delete | FireflyIII\Http\Controllers\Budget\BudgetLimitController@delete | budgets.budget-limits.create, budgets.budget-limits.edit, budgets.budget-limits.show |
| GET / HEAD | budget-limits/edit/{budgetLimit} | budget-limits.edit | FireflyIII\Http\Controllers\Budget\BudgetLimitController@edit | budgets.budget-limits.create, budgets.budget-limits.edit, budgets.budget-limits.show |
| GET / HEAD | budget-limits/show/{budgetLimit} | budget-limits.show | FireflyIII\Http\Controllers\Budget\BudgetLimitController@show | budgets.budget-limits.create, budgets.budget-limits.edit, budgets.budget-limits.show |
| POST | budget-limits/store | budget-limits.store | FireflyIII\Http\Controllers\Budget\BudgetLimitController@store | budgets.budget-limits.create, budgets.budget-limits.edit, budgets.budget-limits.show |
| POST | budget-limits/update/{budgetLimit} | budget-limits.update | FireflyIII\Http\Controllers\Budget\BudgetLimitController@update | budgets.budget-limits.create, budgets.budget-limits.edit, budgets.budget-limits.show |
| GET / HEAD | budgets/create | budgets.create | FireflyIII\Http\Controllers\Budget\CreateController@create | budgets.create |
| GET / HEAD | budgets/delete/{budget} | budgets.delete | FireflyIII\Http\Controllers\Budget\DeleteController@delete | budgets.delete |
| POST | budgets/destroy/{budget} | budgets.destroy | FireflyIII\Http\Controllers\Budget\DeleteController@destroy | budgets.delete |
| GET / HEAD | budgets/edit/{budget} | budgets.edit | FireflyIII\Http\Controllers\Budget\EditController@edit | budgets.edit |
| GET / HEAD | budgets/list/no-budget/all | budgets.no-budget-all | FireflyIII\Http\Controllers\Budget\ShowController@noBudgetAll | budgets.no-budget, budgets.show |
| GET / HEAD | budgets/list/no-budget/{start_date?}/{end_date?} | budgets.no-budget | FireflyIII\Http\Controllers\Budget\ShowController@noBudget | budgets.no-budget, budgets.show |
| POST | budgets/reorder | budgets.reorder | FireflyIII\Http\Controllers\Budget\IndexController@reorder | budgets.index |
| GET / HEAD | budgets/show/{budget} | budgets.show | FireflyIII\Http\Controllers\Budget\ShowController@show | budgets.no-budget, budgets.show |
| GET / HEAD | budgets/show/{budget}/{budgetLimit} | budgets.show.limit | FireflyIII\Http\Controllers\Budget\ShowController@showByBudgetLimit | budgets.no-budget, budgets.show |
| POST | budgets/store | budgets.store | FireflyIII\Http\Controllers\Budget\CreateController@store | budgets.create |
| POST | budgets/update/{budget} | budgets.update | FireflyIII\Http\Controllers\Budget\EditController@update | budgets.edit |
| GET / HEAD | budgets/{start_date?}/{end_date?} | budgets.index | FireflyIII\Http\Controllers\Budget\IndexController@index | budgets.index |
| GET / HEAD | categories | categories.index | FireflyIII\Http\Controllers\Category\IndexController@index | categories.index |
| GET / HEAD | categories/create | categories.create | FireflyIII\Http\Controllers\Category\CreateController@create | categories.create |
| GET / HEAD | categories/delete/{category} | categories.delete | FireflyIII\Http\Controllers\Category\DeleteController@delete | categories.delete |
| POST | categories/destroy/{category} | categories.destroy | FireflyIII\Http\Controllers\Category\DeleteController@destroy | categories.delete |
| GET / HEAD | categories/edit/{category} | categories.edit | FireflyIII\Http\Controllers\Category\EditController@edit | categories.edit |
| GET / HEAD | categories/list/no-category/all | categories.no-category.all | FireflyIII\Http\Controllers\Category\NoCategoryController@showAll | categories.no-category |
| GET / HEAD | categories/list/no-category/{start_date?}/{end_date?} | categories.no-category | FireflyIII\Http\Controllers\Category\NoCategoryController@show | categories.no-category |
| GET / HEAD | categories/show/{category}/all | categories.show.all | FireflyIII\Http\Controllers\Category\ShowController@showAll | categories.show |
| GET / HEAD | categories/show/{category}/{start_date?}/{end_date?} | categories.show | FireflyIII\Http\Controllers\Category\ShowController@show | categories.show |
| POST | categories/store | categories.store | FireflyIII\Http\Controllers\Category\CreateController@store | categories.create |
| POST | categories/update/{category} | categories.update | FireflyIII\Http\Controllers\Category\EditController@update | categories.edit |
| GET / HEAD | chart/account/expense | chart.account.expense | FireflyIII\Http\Controllers\Chart\AccountController@expenseAccounts |  |
| GET / HEAD | chart/account/expense-budget/{account}/all/all | chart.account.expense-budget-all | FireflyIII\Http\Controllers\Chart\AccountController@expenseBudgetAll |  |
| GET / HEAD | chart/account/expense-budget/{account}/{start_date}/{end_date} | chart.account.expense-budget | FireflyIII\Http\Controllers\Chart\AccountController@expenseBudget |  |
| GET / HEAD | chart/account/expense-category/{account}/all/all | chart.account.expense-category-all | FireflyIII\Http\Controllers\Chart\AccountController@expenseCategoryAll |  |
| GET / HEAD | chart/account/expense-category/{account}/{start_date}/{end_date} | chart.account.expense-category | FireflyIII\Http\Controllers\Chart\AccountController@expenseCategory |  |
| GET / HEAD | chart/account/frontpage | chart.account.frontpage | FireflyIII\Http\Controllers\Chart\AccountController@frontpage |  |
| GET / HEAD | chart/account/income-category/{account}/all/all | chart.account.income-category-all | FireflyIII\Http\Controllers\Chart\AccountController@incomeCategoryAll |  |
| GET / HEAD | chart/account/income-category/{account}/{start_date}/{end_date} | chart.account.income-category | FireflyIII\Http\Controllers\Chart\AccountController@incomeCategory |  |
| GET / HEAD | chart/account/period/{account}/{start_date}/{end_date} | chart.account.period | FireflyIII\Http\Controllers\Chart\AccountController@period |  |
| GET / HEAD | chart/account/report/{accountList}/{start_date}/{end_date} | chart.account.report | FireflyIII\Http\Controllers\Chart\AccountController@report |  |
| GET / HEAD | chart/account/revenue | chart.account.revenue | FireflyIII\Http\Controllers\Chart\AccountController@revenueAccounts |  |
| GET / HEAD | chart/bill/frontpage | chart.bill.frontpage | FireflyIII\Http\Controllers\Chart\BillController@frontpage |  |
| GET / HEAD | chart/bill/single/{bill} | chart.bill.single | FireflyIII\Http\Controllers\Chart\BillController@single |  |
| GET / HEAD | chart/budget/budget/expense/{accountList}/{budgetList}/{start_date}/{end_date} | chart.budget.budget-expense | FireflyIII\Http\Controllers\Chart\BudgetReportController@budgetExpense |  |
| GET / HEAD | chart/budget/budget/{budget} | chart.budget.budget | FireflyIII\Http\Controllers\Chart\BudgetController@budget |  |
| GET / HEAD | chart/budget/budget/{budget}/{budgetLimit} | chart.budget.budget-limit | FireflyIII\Http\Controllers\Chart\BudgetController@budgetLimit |  |
| GET / HEAD | chart/budget/category/expense/{accountList}/{budgetList}/{start_date}/{end_date} | chart.budget.category-expense | FireflyIII\Http\Controllers\Chart\BudgetReportController@categoryExpense |  |
| GET / HEAD | chart/budget/destination-account/expense/{accountList}/{budgetList}/{start_date}/{end_date} | chart.budget.destination-account-expense | FireflyIII\Http\Controllers\Chart\BudgetReportController@destinationAccountExpense |  |
| GET / HEAD | chart/budget/expense-asset/{budget}/{budgetLimit?} | chart.budget.expense-asset | FireflyIII\Http\Controllers\Chart\BudgetController@expenseAsset |  |
| GET / HEAD | chart/budget/expense-category/{budget}/{budgetLimit?} | chart.budget.expense-category | FireflyIII\Http\Controllers\Chart\BudgetController@expenseCategory |  |
| GET / HEAD | chart/budget/expense-expense/{budget}/{budgetLimit?} | chart.budget.expense-expense | FireflyIII\Http\Controllers\Chart\BudgetController@expenseExpense |  |
| GET / HEAD | chart/budget/frontpage | chart.budget.frontpage | FireflyIII\Http\Controllers\Chart\BudgetController@frontpage |  |
| GET / HEAD | chart/budget/operations/{accountList}/{budget}/{start_date}/{end_date} | chart.budget.main | FireflyIII\Http\Controllers\Chart\BudgetReportController@mainChart |  |
| GET / HEAD | chart/budget/period/0/{currency}/{accountList}/{start_date}/{end_date} | chart.budget.period.no-budget | FireflyIII\Http\Controllers\Chart\BudgetController@periodNoBudget |  |
| GET / HEAD | chart/budget/period/{budget}/{currency}/{accountList}/{start_date}/{end_date} | chart.budget.period | FireflyIII\Http\Controllers\Chart\BudgetController@period |  |
| GET / HEAD | chart/budget/source-account/expense/{accountList}/{budgetList}/{start_date}/{end_date} | chart.budget.source-account-expense | FireflyIII\Http\Controllers\Chart\BudgetReportController@sourceAccountExpense |  |
| GET / HEAD | chart/category/all/{category} | chart.category.all | FireflyIII\Http\Controllers\Chart\CategoryController@all |  |
| GET / HEAD | chart/category/budget/expense/{accountList}/{categoryList}/{start_date}/{end_date} | chart.category.budget-expense | FireflyIII\Http\Controllers\Chart\CategoryReportController@budgetExpense |  |
| GET / HEAD | chart/category/category/expense/{accountList}/{categoryList}/{start_date}/{end_date} | chart.category.category-expense | FireflyIII\Http\Controllers\Chart\CategoryReportController@categoryExpense |  |
| GET / HEAD | chart/category/category/income/{accountList}/{categoryList}/{start_date}/{end_date} | chart.category.category-income | FireflyIII\Http\Controllers\Chart\CategoryReportController@categoryIncome |  |
| GET / HEAD | chart/category/dest/expense/{accountList}/{categoryList}/{start_date}/{end_date} | chart.category.dest-expense | FireflyIII\Http\Controllers\Chart\CategoryReportController@destinationExpense |  |
| GET / HEAD | chart/category/dest/income/{accountList}/{categoryList}/{start_date}/{end_date} | chart.category.dest-income | FireflyIII\Http\Controllers\Chart\CategoryReportController@destinationIncome |  |
| GET / HEAD | chart/category/frontpage | chart.category.frontpage | FireflyIII\Http\Controllers\Chart\CategoryController@frontPage |  |
| GET / HEAD | chart/category/operations/{accountList}/{category}/{start_date}/{end_date} | chart.category.main | FireflyIII\Http\Controllers\Chart\CategoryReportController@mainChart |  |
| GET / HEAD | chart/category/period/{category} | chart.category.current | FireflyIII\Http\Controllers\Chart\CategoryController@currentPeriod |  |
| GET / HEAD | chart/category/period/{category}/{date} | chart.category.specific | FireflyIII\Http\Controllers\Chart\CategoryController@specificPeriod |  |
| GET / HEAD | chart/category/report-period/0/{accountList}/{start_date}/{end_date} | chart.category.period.no-category | FireflyIII\Http\Controllers\Chart\CategoryController@reportPeriodNoCategory |  |
| GET / HEAD | chart/category/report-period/{category}/{accountList}/{start_date}/{end_date} | chart.category.period | FireflyIII\Http\Controllers\Chart\CategoryController@reportPeriod |  |
| GET / HEAD | chart/category/source/expense/{accountList}/{categoryList}/{start_date}/{end_date} | chart.category.source-expense | FireflyIII\Http\Controllers\Chart\CategoryReportController@sourceExpense |  |
| GET / HEAD | chart/category/source/income/{accountList}/{categoryList}/{start_date}/{end_date} | chart.category.source-income | FireflyIII\Http\Controllers\Chart\CategoryReportController@sourceIncome |  |
| GET / HEAD | chart/double/budget/expense/{accountList}/{doubleList}/{start_date}/{end_date} | chart.double.budget-expense | FireflyIII\Http\Controllers\Chart\DoubleReportController@budgetExpense |  |
| GET / HEAD | chart/double/category/expense/{accountList}/{doubleList}/{start_date}/{end_date} | chart.double.category-expense | FireflyIII\Http\Controllers\Chart\DoubleReportController@categoryExpense |  |
| GET / HEAD | chart/double/category/income/{accountList}/{doubleList}/{start_date}/{end_date} | chart.double.category-income | FireflyIII\Http\Controllers\Chart\DoubleReportController@categoryIncome |  |
| GET / HEAD | chart/double/main/{accountList}/{account}/{start_date}/{end_date} | chart.double.main | FireflyIII\Http\Controllers\Chart\DoubleReportController@mainChart |  |
| GET / HEAD | chart/double/tag/expense/{accountList}/{doubleList}/{start_date}/{end_date} | chart.double.tag-expense | FireflyIII\Http\Controllers\Chart\DoubleReportController@tagExpense |  |
| GET / HEAD | chart/double/tag/income/{accountList}/{doubleList}/{start_date}/{end_date} | chart.double.tag-income | FireflyIII\Http\Controllers\Chart\DoubleReportController@tagIncome |  |
| GET / HEAD | chart/piggy-bank/{piggyBank} | chart.piggy-bank.history | FireflyIII\Http\Controllers\Chart\PiggyBankController@history |  |
| GET / HEAD | chart/report/net-worth/{accountList}/{start_date}/{end_date} | chart.report.net-worth | FireflyIII\Http\Controllers\Chart\ReportController@netWorth |  |
| GET / HEAD | chart/report/operations/{accountList}/{start_date}/{end_date} | chart.report.operations | FireflyIII\Http\Controllers\Chart\ReportController@operations |  |
| GET / HEAD | chart/tag/budget/expense/{accountList}/{tagList}/{start_date}/{end_date} | chart.tag.budget-expense | FireflyIII\Http\Controllers\Chart\TagReportController@budgetExpense |  |
| GET / HEAD | chart/tag/category/expense/{accountList}/{tagList}/{start_date}/{end_date} | chart.tag.category-expense | FireflyIII\Http\Controllers\Chart\TagReportController@categoryExpense |  |
| GET / HEAD | chart/tag/category/income/{accountList}/{tagList}/{start_date}/{end_date} | chart.tag.category-income | FireflyIII\Http\Controllers\Chart\TagReportController@categoryIncome |  |
| GET / HEAD | chart/tag/dest/expense/{accountList}/{tagList}/{start_date}/{end_date} | chart.tag.dest-expense | FireflyIII\Http\Controllers\Chart\TagReportController@destinationExpense |  |
| GET / HEAD | chart/tag/dest/income/{accountList}/{tagList}/{start_date}/{end_date} | chart.tag.dest-income | FireflyIII\Http\Controllers\Chart\TagReportController@destinationIncome |  |
| GET / HEAD | chart/tag/operations/{accountList}/{tag}/{start_date}/{end_date} | chart.tag.main | FireflyIII\Http\Controllers\Chart\TagReportController@mainChart |  |
| GET / HEAD | chart/tag/source/expense/{accountList}/{tagList}/{start_date}/{end_date} | chart.tag.source-expense | FireflyIII\Http\Controllers\Chart\TagReportController@sourceExpense |  |
| GET / HEAD | chart/tag/source/income/{accountList}/{tagList}/{start_date}/{end_date} | chart.tag.source-income | FireflyIII\Http\Controllers\Chart\TagReportController@sourceIncome |  |
| GET / HEAD | chart/tag/tag/expense/{accountList}/{tagList}/{start_date}/{end_date} | chart.tag.tag-expense | FireflyIII\Http\Controllers\Chart\TagReportController@tagExpense |  |
| GET / HEAD | chart/tag/tag/income/{accountList}/{tagList}/{start_date}/{end_date} | chart.tag.tag-income | FireflyIII\Http\Controllers\Chart\TagReportController@tagIncome |  |
| GET / HEAD | chart/transactions/budgets/{start_date}/{end_date} | chart.transactions.budgets | FireflyIII\Http\Controllers\Chart\TransactionController@budgets |  |
| GET / HEAD | chart/transactions/categories/{objectType}/{start_date}/{end_date} | chart.transactions.categories | FireflyIII\Http\Controllers\Chart\TransactionController@categories |  |
| GET / HEAD | chart/transactions/destinationAccounts/{objectType}/{start_date}/{end_date} | chart.transactions.destinationAccounts | FireflyIII\Http\Controllers\Chart\TransactionController@destinationAccounts |  |
| GET / HEAD | chart/transactions/sourceAccounts/{objectType}/{start_date}/{end_date} | chart.transactions.sourceAccounts | FireflyIII\Http\Controllers\Chart\TransactionController@sourceAccounts |  |
| GET / HEAD | cron/run/{cliToken} | cron.cron | FireflyIII\Http\Controllers\System\CronController@cron |  |
| GET / HEAD | currencies | currencies.index | FireflyIII\Http\Controllers\TransactionCurrency\IndexController@index | currencies.index |
| GET / HEAD | currencies/create | currencies.create | FireflyIII\Http\Controllers\TransactionCurrency\CreateController@create | currencies.create |
| GET / HEAD | currencies/delete/{currency} | currencies.delete | FireflyIII\Http\Controllers\TransactionCurrency\DeleteController@delete | currencies.delete |
| POST | currencies/destroy/{currency} | currencies.destroy | FireflyIII\Http\Controllers\TransactionCurrency\DeleteController@destroy | currencies.delete |
| GET / HEAD | currencies/edit/{currency} | currencies.edit | FireflyIII\Http\Controllers\TransactionCurrency\EditController@edit | currencies.edit |
| POST | currencies/store | currencies.store | FireflyIII\Http\Controllers\TransactionCurrency\CreateController@store | currencies.create |
| POST | currencies/update/{currency} | currencies.update | FireflyIII\Http\Controllers\TransactionCurrency\EditController@update | currencies.edit |
| POST | daterange | daterange | FireflyIII\Http\Controllers\HomeController@dateRange | index |
| GET / HEAD | debug | debug | FireflyIII\Http\Controllers\DebugController@index | debug, partials.debug-table, test.api-test |
| GET / HEAD | debug/api-test | api-test | FireflyIII\Http\Controllers\DebugController@apiTest | debug, partials.debug-table, test.api-test |
| GET / HEAD | error | error | FireflyIII\Http\Controllers\DebugController@displayError | debug, partials.debug-table, test.api-test |
| GET / HEAD | exchange-rates | exchange-rates.index | FireflyIII\Http\Controllers\ExchangeRates\IndexController@index | exchange-rates.index, exchange-rates.rates |
| GET / HEAD | exchange-rates/{fromCurrencyCode}/{toCurrencyCode} | exchange-rates.rates | FireflyIII\Http\Controllers\ExchangeRates\IndexController@rates | exchange-rates.index, exchange-rates.rates |
| GET / HEAD | export | export.index | FireflyIII\Http\Controllers\Export\IndexController@index | export.index |
| POST | export/export | export.export | FireflyIII\Http\Controllers\Export\IndexController@export | export.index |
| GET / HEAD | flash | test-flash | FireflyIII\Http\Controllers\DebugController@testFlash | debug, partials.debug-table, test.api-test |
| GET / HEAD | flush | flush | FireflyIII\Http\Controllers\DebugController@flush | debug, partials.debug-table, test.api-test |
| GET / HEAD | groups | object-groups.index | FireflyIII\Http\Controllers\ObjectGroup\IndexController@index | object-groups.index |
| GET / HEAD | groups/delete/{objectGroup} | object-groups.delete | FireflyIII\Http\Controllers\ObjectGroup\DeleteController@delete | object-groups.delete |
| POST | groups/destroy/{objectGroup} | object-groups.destroy | FireflyIII\Http\Controllers\ObjectGroup\DeleteController@destroy | object-groups.delete |
| GET / HEAD | groups/edit/{objectGroup} | object-groups.edit | FireflyIII\Http\Controllers\ObjectGroup\EditController@edit | object-groups.edit |
| POST | groups/set-order/{objectGroup} | object-groups.set-order | FireflyIII\Http\Controllers\ObjectGroup\IndexController@setOrder | object-groups.index |
| POST | groups/update/{objectGroup} | object-groups.update | FireflyIII\Http\Controllers\ObjectGroup\EditController@update | object-groups.edit |
| GET / HEAD | health | healthcheck | FireflyIII\Http\Controllers\System\HealthcheckController@check |  |
| GET / HEAD | home | home | FireflyIII\Http\Controllers\HomeController@index | index |
| GET / HEAD | inactive-accounts/{objectType} | accounts.inactive.index | FireflyIII\Http\Controllers\Account\IndexController@inactive | accounts.index |
| GET / HEAD | install | installer.index | FireflyIII\Http\Controllers\System\InstallController@index | install.index |
| POST | install/runCommand | installer.runCommand | FireflyIII\Http\Controllers\System\InstallController@runCommand | install.index |
| GET / HEAD | invitee/{code} | invite | FireflyIII\Http\Controllers\Auth\RegisterController@showInviteForm | auth.register, error |
| GET / HEAD | json/action | json.action | FireflyIII\Http\Controllers\Json\RuleController@action | rules.partials.action, rules.partials.trigger |
| GET / HEAD | json/box/available | json.box.available | FireflyIII\Http\Controllers\Json\BoxController@available |  |
| GET / HEAD | json/box/balance | json.box.balance | FireflyIII\Http\Controllers\Json\BoxController@balance |  |
| GET / HEAD | json/box/net-worth | json.box.net-worth | FireflyIII\Http\Controllers\Json\BoxController@netWorth |  |
| GET / HEAD | json/budget/total-budgeted/{currency}/{start_date}/{end_date} | json.budget.total-budgeted | FireflyIII\Http\Controllers\Json\BudgetController@getBudgetInformation |  |
| GET / HEAD | json/frontpage/piggy-banks | json.fp.piggy-banks | FireflyIII\Http\Controllers\Json\FrontpageController@piggyBanks | json.piggy-banks |
| POST | json/intro/enable/{route}/{specificPage?} | json.intro.enable | FireflyIII\Http\Controllers\Json\IntroController@postEnable |  |
| POST | json/intro/finished/{route}/{specificPage?} | json.intro.finished | FireflyIII\Http\Controllers\Json\IntroController@postFinished |  |
| GET / HEAD | json/intro/{route}/{specificPage?} | json.intro | FireflyIII\Http\Controllers\Json\IntroController@getIntroSteps |  |
| GET / HEAD | json/trigger | json.trigger | FireflyIII\Http\Controllers\Json\RuleController@trigger | rules.partials.action, rules.partials.trigger |
| GET / HEAD | login | login | FireflyIII\Http\Controllers\Auth\LoginController@showLoginForm | auth.login |
| POST | login | login.post | FireflyIII\Http\Controllers\Auth\LoginController@login | auth.login |
| POST | logout | logout | FireflyIII\Http\Controllers\Auth\LoginController@logout | auth.login |
| GET / HEAD | mfa/backup-codes | profile.mfa.backup-codes | FireflyIII\Http\Controllers\Profile\MfaController@backupCodes | profile.mfa.backup-codes-intro, profile.mfa.backup-codes-post, profile.mfa.disable-mfa, profile.mfa.enable-mfa, profile.mfa.index |
| POST | mfa/backup-codes | profile.mfa.backup-codes.post | FireflyIII\Http\Controllers\Profile\MfaController@backupCodesPost | profile.mfa.backup-codes-intro, profile.mfa.backup-codes-post, profile.mfa.disable-mfa, profile.mfa.enable-mfa, profile.mfa.index |
| GET / HEAD | mfa/disableMFA | profile.mfa.disableMFA | FireflyIII\Http\Controllers\Profile\MfaController@disableMFA | profile.mfa.backup-codes-intro, profile.mfa.backup-codes-post, profile.mfa.disable-mfa, profile.mfa.enable-mfa, profile.mfa.index |
| POST | mfa/disableMFA | profile.mfa.disableMFA.post | FireflyIII\Http\Controllers\Profile\MfaController@disableMFAPost | profile.mfa.backup-codes-intro, profile.mfa.backup-codes-post, profile.mfa.disable-mfa, profile.mfa.enable-mfa, profile.mfa.index |
| GET / HEAD | mfa/enableMFA | profile.mfa.enableMFA | FireflyIII\Http\Controllers\Profile\MfaController@enableMFA | profile.mfa.backup-codes-intro, profile.mfa.backup-codes-post, profile.mfa.disable-mfa, profile.mfa.enable-mfa, profile.mfa.index |
| POST | mfa/enableMFA | profile.mfa.enableMFA.post | FireflyIII\Http\Controllers\Profile\MfaController@enableMFAPost | profile.mfa.backup-codes-intro, profile.mfa.backup-codes-post, profile.mfa.disable-mfa, profile.mfa.enable-mfa, profile.mfa.index |
| GET / HEAD | mfa/index | profile.mfa.index | FireflyIII\Http\Controllers\Profile\MfaController@index | profile.mfa.backup-codes-intro, profile.mfa.backup-codes-post, profile.mfa.disable-mfa, profile.mfa.enable-mfa, profile.mfa.index |
| GET / HEAD | new-user | new-user.index | FireflyIII\Http\Controllers\NewUserController@index | new-user.index |
| POST | new-user/submit | new-user.submit | FireflyIII\Http\Controllers\NewUserController@submit | new-user.index |
| GET / HEAD | oauth/authorize | passport.authorizations.authorize | Laravel\Passport\Http\Controllers\AuthorizationController@authorize |  |
| POST | oauth/authorize | passport.authorizations.approve | Laravel\Passport\Http\Controllers\ApproveAuthorizationController@approve |  |
| DELETE | oauth/authorize | passport.authorizations.deny | Laravel\Passport\Http\Controllers\DenyAuthorizationController@deny |  |
| GET / HEAD | oauth/clients | passport.clients.index | Laravel\Passport\Http\Controllers\ClientController@forUser |  |
| POST | oauth/clients | passport.clients.store | Laravel\Passport\Http\Controllers\ClientController@store |  |
| PUT | oauth/clients/{client_id} | passport.clients.update | Laravel\Passport\Http\Controllers\ClientController@update |  |
| DELETE | oauth/clients/{client_id} | passport.clients.destroy | Laravel\Passport\Http\Controllers\ClientController@destroy |  |
| GET / HEAD | oauth/personal-access-tokens | passport.personal.tokens.index | Laravel\Passport\Http\Controllers\PersonalAccessTokenController@forUser |  |
| POST | oauth/personal-access-tokens | passport.personal.tokens.store | Laravel\Passport\Http\Controllers\PersonalAccessTokenController@store |  |
| DELETE | oauth/personal-access-tokens/{token_id} | passport.personal.tokens.destroy | Laravel\Passport\Http\Controllers\PersonalAccessTokenController@destroy |  |
| GET / HEAD | oauth/scopes | passport.scopes.index | Laravel\Passport\Http\Controllers\ScopeController@all |  |
| POST | oauth/token | passport.token | Laravel\Passport\Http\Controllers\AccessTokenController@issueToken |  |
| POST | oauth/token/refresh | passport.token.refresh | Laravel\Passport\Http\Controllers\TransientTokenController@refresh |  |
| GET / HEAD | oauth/tokens | passport.tokens.index | Laravel\Passport\Http\Controllers\AuthorizedAccessTokenController@forUser |  |
| DELETE | oauth/tokens/{token_id} | passport.tokens.destroy | Laravel\Passport\Http\Controllers\AuthorizedAccessTokenController@destroy |  |
| POST | password/email | password.email | FireflyIII\Http\Controllers\Auth\ForgotPasswordController@sendResetLinkEmail | auth.passwords.email, error |
| POST | password/reset | password.reset.post | FireflyIII\Http\Controllers\Auth\ResetPasswordController@reset | auth.passwords.reset, error |
| GET / HEAD | password/reset | password.reset.request | FireflyIII\Http\Controllers\Auth\ForgotPasswordController@showLinkRequestForm | auth.passwords.email, error |
| GET / HEAD | password/reset/{token} | password.reset | FireflyIII\Http\Controllers\Auth\ResetPasswordController@showResetForm | auth.passwords.reset, error |
| GET / HEAD | piggy-banks | piggy-banks.index | FireflyIII\Http\Controllers\PiggyBank\IndexController@index | piggy-banks.index |
| GET / HEAD | piggy-banks/add-money/{piggyBank} | piggy-banks.add-money-mobile | FireflyIII\Http\Controllers\PiggyBank\AmountController@addMobile | piggy-banks.add, piggy-banks.add-mobile, piggy-banks.remove, piggy-banks.remove-mobile |
| GET / HEAD | piggy-banks/add/{piggyBank} | piggy-banks.add-money | FireflyIII\Http\Controllers\PiggyBank\AmountController@add | piggy-banks.add, piggy-banks.add-mobile, piggy-banks.remove, piggy-banks.remove-mobile |
| POST | piggy-banks/add/{piggyBank} | piggy-banks.add | FireflyIII\Http\Controllers\PiggyBank\AmountController@postAdd | piggy-banks.add, piggy-banks.add-mobile, piggy-banks.remove, piggy-banks.remove-mobile |
| GET / HEAD | piggy-banks/create | piggy-banks.create | FireflyIII\Http\Controllers\PiggyBank\CreateController@create | piggy-banks.create |
| GET / HEAD | piggy-banks/delete/{piggyBank} | piggy-banks.delete | FireflyIII\Http\Controllers\PiggyBank\DeleteController@delete | piggy-banks.delete |
| POST | piggy-banks/destroy/{piggyBank} | piggy-banks.destroy | FireflyIII\Http\Controllers\PiggyBank\DeleteController@destroy | piggy-banks.delete |
| GET / HEAD | piggy-banks/edit/{piggyBank} | piggy-banks.edit | FireflyIII\Http\Controllers\PiggyBank\EditController@edit | piggy-banks.edit |
| GET / HEAD | piggy-banks/remove-money/{piggyBank} | piggy-banks.remove-money-mobile | FireflyIII\Http\Controllers\PiggyBank\AmountController@removeMobile | piggy-banks.add, piggy-banks.add-mobile, piggy-banks.remove, piggy-banks.remove-mobile |
| GET / HEAD | piggy-banks/remove/{piggyBank} | piggy-banks.remove-money | FireflyIII\Http\Controllers\PiggyBank\AmountController@remove | piggy-banks.add, piggy-banks.add-mobile, piggy-banks.remove, piggy-banks.remove-mobile |
| POST | piggy-banks/remove/{piggyBank} | piggy-banks.remove | FireflyIII\Http\Controllers\PiggyBank\AmountController@postRemove | piggy-banks.add, piggy-banks.add-mobile, piggy-banks.remove, piggy-banks.remove-mobile |
| POST | piggy-banks/reset-history/{piggyBank} | piggy-banks.reset | FireflyIII\Http\Controllers\PiggyBank\EditController@resetHistory | piggy-banks.edit |
| POST | piggy-banks/set-order/{piggyBank} | piggy-banks.set-order | FireflyIII\Http\Controllers\PiggyBank\IndexController@setOrder | piggy-banks.index |
| GET / HEAD | piggy-banks/show/{piggyBank} | piggy-banks.show | FireflyIII\Http\Controllers\PiggyBank\ShowController@show | piggy-banks.show |
| POST | piggy-banks/store | piggy-banks.store | FireflyIII\Http\Controllers\PiggyBank\CreateController@store | piggy-banks.create |
| POST | piggy-banks/update/{piggyBank} | piggy-banks.update | FireflyIII\Http\Controllers\PiggyBank\EditController@update | piggy-banks.edit |
| GET / HEAD | popup/general | popup.general | FireflyIII\Http\Controllers\Popup\ReportController@general |  |
| GET / HEAD | preferences | preferences.index | FireflyIII\Http\Controllers\PreferencesController@index | preferences.index |
| POST | preferences | preferences.update | FireflyIII\Http\Controllers\PreferencesController@postIndex | preferences.index |
| POST | preferences/dark-mode | preferences.dark-mode | FireflyIII\Http\Controllers\PreferencesController@setDarkMode | preferences.index |
| POST | preferences/liquid-glass | preferences.liquid-glass | FireflyIII\Http\Controllers\PreferencesController@setLiquidGlass | preferences.index |
| POST | preferences/sidebar-collapse | preferences.sidebar-collapse | FireflyIII\Http\Controllers\PreferencesController@setSidebarCollapse | preferences.index |
| POST | preferences/test-notification | preferences.test-notification | FireflyIII\Http\Controllers\PreferencesController@testNotification | preferences.index |
| GET / HEAD | profile | profile.index | FireflyIII\Http\Controllers\ProfileController@index | profile.change-email, profile.change-name, profile.change-password, profile.delete-account, profile.index, profile.logout-other-sessions |
| GET / HEAD | profile/change-email | profile.change-email | FireflyIII\Http\Controllers\ProfileController@changeEmail | profile.change-email, profile.change-name, profile.change-password, profile.delete-account, profile.index, profile.logout-other-sessions |
| POST | profile/change-email | profile.change-email.post | FireflyIII\Http\Controllers\ProfileController@postChangeEmail | profile.change-email, profile.change-name, profile.change-password, profile.delete-account, profile.index, profile.logout-other-sessions |
| GET / HEAD | profile/change-name | profile.change-name | FireflyIII\Http\Controllers\ProfileController@changeName | profile.change-email, profile.change-name, profile.change-password, profile.delete-account, profile.index, profile.logout-other-sessions |
| POST | profile/change-name | profile.change-name.post | FireflyIII\Http\Controllers\ProfileController@postChangeName | profile.change-email, profile.change-name, profile.change-password, profile.delete-account, profile.index, profile.logout-other-sessions |
| GET / HEAD | profile/change-password | profile.change-password | FireflyIII\Http\Controllers\ProfileController@changePassword | profile.change-email, profile.change-name, profile.change-password, profile.delete-account, profile.index, profile.logout-other-sessions |
| POST | profile/change-password | profile.change-password.post | FireflyIII\Http\Controllers\ProfileController@postChangePassword | profile.change-email, profile.change-name, profile.change-password, profile.delete-account, profile.index, profile.logout-other-sessions |
| GET / HEAD | profile/confirm-email-change/{token} | profile.confirm-email-change | FireflyIII\Http\Controllers\ProfileController@confirmEmailChange | profile.change-email, profile.change-name, profile.change-password, profile.delete-account, profile.index, profile.logout-other-sessions |
| GET / HEAD | profile/delete-account | profile.delete-account | FireflyIII\Http\Controllers\ProfileController@deleteAccount | profile.change-email, profile.change-name, profile.change-password, profile.delete-account, profile.index, profile.logout-other-sessions |
| POST | profile/delete-account | profile.delete-account.post | FireflyIII\Http\Controllers\ProfileController@postDeleteAccount | profile.change-email, profile.change-name, profile.change-password, profile.delete-account, profile.index, profile.logout-other-sessions |
| GET / HEAD | profile/logout-others | profile.logout-others | FireflyIII\Http\Controllers\ProfileController@logoutOtherSessions | profile.change-email, profile.change-name, profile.change-password, profile.delete-account, profile.index, profile.logout-other-sessions |
| POST | profile/logout-others | profile.logout-others.post | FireflyIII\Http\Controllers\ProfileController@postLogoutOtherSessions | profile.change-email, profile.change-name, profile.change-password, profile.delete-account, profile.index, profile.logout-other-sessions |
| POST | profile/regenerate | profile.regenerate | FireflyIII\Http\Controllers\ProfileController@regenerate | profile.change-email, profile.change-name, profile.change-password, profile.delete-account, profile.index, profile.logout-other-sessions |
| GET / HEAD | profile/undo-email-change/{token}/{oldAddressHash} | profile.undo-email-change | FireflyIII\Http\Controllers\ProfileController@undoEmailChange | profile.change-email, profile.change-name, profile.change-password, profile.delete-account, profile.index, profile.logout-other-sessions |
| GET / HEAD | recurring | recurring.index | FireflyIII\Http\Controllers\Recurring\IndexController@index | recurring.index |
| GET / HEAD | recurring/create | recurring.create | FireflyIII\Http\Controllers\Recurring\CreateController@create | recurring.create |
| GET / HEAD | recurring/create-from-transaction/{tj} | recurring.create-from-journal | FireflyIII\Http\Controllers\Recurring\CreateController@createFromJournal | recurring.create |
| GET / HEAD | recurring/delete/{recurrence} | recurring.delete | FireflyIII\Http\Controllers\Recurring\DeleteController@delete | recurring.delete |
| POST | recurring/destroy/{recurrence} | recurring.destroy | FireflyIII\Http\Controllers\Recurring\DeleteController@destroy | recurring.delete |
| GET / HEAD | recurring/edit/{recurrence} | recurring.edit | FireflyIII\Http\Controllers\Recurring\EditController@edit | recurring.edit |
| GET / HEAD | recurring/events | recurring.events | FireflyIII\Http\Controllers\Json\RecurrenceController@events |  |
| GET / HEAD | recurring/show/{recurrence} | recurring.show | FireflyIII\Http\Controllers\Recurring\ShowController@show | recurring.show |
| POST | recurring/store | recurring.store | FireflyIII\Http\Controllers\Recurring\CreateController@store | recurring.create |
| GET / HEAD | recurring/suggest | recurring.suggest | FireflyIII\Http\Controllers\Json\RecurrenceController@suggest |  |
| POST | recurring/trigger/{recurrence} | recurring.trigger | FireflyIII\Http\Controllers\Recurring\TriggerController@trigger |  |
| POST | recurring/update/{recurrence} | recurring.update | FireflyIII\Http\Controllers\Recurring\EditController@update | recurring.edit |
| GET / HEAD | register | register | FireflyIII\Http\Controllers\Auth\RegisterController@showRegistrationForm | auth.register, error |
| POST | register |  | FireflyIII\Http\Controllers\Auth\RegisterController@register | auth.register, error |
| GET / HEAD | report-data/account/general/{accountList}/{start_date}/{end_date} | report-data.account.general | FireflyIII\Http\Controllers\Report\AccountController@general | reports.partials.accounts |
| GET / HEAD | report-data/balance/general/{accountList}/{start_date}/{end_date} | report-data.balance.general | FireflyIII\Http\Controllers\Report\BalanceController@general | reports.partials.balance |
| GET / HEAD | report-data/bill/overview/{accountList}/{start_date}/{end_date} | report-data.bills.overview | FireflyIII\Http\Controllers\Report\BillController@overview | reports.partials.bills |
| GET / HEAD | report-data/budget/account-per-budget/{accountList}/{budgetList}/{start_date}/{end_date} | report-data.budget.account-per-budget | FireflyIII\Http\Controllers\Report\BudgetController@accountPerBudget | reports.budget.partials.account-per-budget, reports.budget.partials.accounts, reports.budget.partials.avg-expenses, reports.budget.partials.budgets, reports.budget.partials.top-expenses, reports.partials.budget-period, reports.partials.budgets |
| GET / HEAD | report-data/budget/accounts/{accountList}/{budgetList}/{start_date}/{end_date} | report-data.budget.accounts | FireflyIII\Http\Controllers\Report\BudgetController@accounts | reports.budget.partials.account-per-budget, reports.budget.partials.accounts, reports.budget.partials.avg-expenses, reports.budget.partials.budgets, reports.budget.partials.top-expenses, reports.partials.budget-period, reports.partials.budgets |
| GET / HEAD | report-data/budget/avg-expenses/{accountList}/{budgetList}/{start_date}/{end_date} | report-data.budget.avg-expenses | FireflyIII\Http\Controllers\Report\BudgetController@avgExpenses | reports.budget.partials.account-per-budget, reports.budget.partials.accounts, reports.budget.partials.avg-expenses, reports.budget.partials.budgets, reports.budget.partials.top-expenses, reports.partials.budget-period, reports.partials.budgets |
| GET / HEAD | report-data/budget/budgets/{accountList}/{budgetList}/{start_date}/{end_date} | report-data.budget.budgets | FireflyIII\Http\Controllers\Report\BudgetController@budgets | reports.budget.partials.account-per-budget, reports.budget.partials.accounts, reports.budget.partials.avg-expenses, reports.budget.partials.budgets, reports.budget.partials.top-expenses, reports.partials.budget-period, reports.partials.budgets |
| GET / HEAD | report-data/budget/general/{accountList}/{start_date}/{end_date} | report-data.budget.general | FireflyIII\Http\Controllers\Report\BudgetController@general | reports.budget.partials.account-per-budget, reports.budget.partials.accounts, reports.budget.partials.avg-expenses, reports.budget.partials.budgets, reports.budget.partials.top-expenses, reports.partials.budget-period, reports.partials.budgets |
| GET / HEAD | report-data/budget/period/{accountList}/{start_date}/{end_date} | report-data.budget.period | FireflyIII\Http\Controllers\Report\BudgetController@period | reports.budget.partials.account-per-budget, reports.budget.partials.accounts, reports.budget.partials.avg-expenses, reports.budget.partials.budgets, reports.budget.partials.top-expenses, reports.partials.budget-period, reports.partials.budgets |
| GET / HEAD | report-data/budget/top-expenses/{accountList}/{budgetList}/{start_date}/{end_date} | report-data.budget.top-expenses | FireflyIII\Http\Controllers\Report\BudgetController@topExpenses | reports.budget.partials.account-per-budget, reports.budget.partials.accounts, reports.budget.partials.avg-expenses, reports.budget.partials.budgets, reports.budget.partials.top-expenses, reports.partials.budget-period, reports.partials.budgets |
| GET / HEAD | report-data/category/account-per-category/{accountList}/{categoryList}/{start_date}/{end_date} | report-data.category.account-per-category | FireflyIII\Http\Controllers\Report\CategoryController@accountPerCategory | reports.category.partials.account-per-category, reports.category.partials.accounts, reports.category.partials.avg-expenses, reports.category.partials.avg-income, reports.category.partials.categories, reports.category.partials.top-expenses, reports.category.partials.top-income, reports.partials.categories, reports.partials.category-period |
| GET / HEAD | report-data/category/accounts/{accountList}/{categoryList}/{start_date}/{end_date} | report-data.category.accounts | FireflyIII\Http\Controllers\Report\CategoryController@accounts | reports.category.partials.account-per-category, reports.category.partials.accounts, reports.category.partials.avg-expenses, reports.category.partials.avg-income, reports.category.partials.categories, reports.category.partials.top-expenses, reports.category.partials.top-income, reports.partials.categories, reports.partials.category-period |
| GET / HEAD | report-data/category/avg-expenses/{accountList}/{categoryList}/{start_date}/{end_date} | report-data.category.avg-expenses | FireflyIII\Http\Controllers\Report\CategoryController@avgExpenses | reports.category.partials.account-per-category, reports.category.partials.accounts, reports.category.partials.avg-expenses, reports.category.partials.avg-income, reports.category.partials.categories, reports.category.partials.top-expenses, reports.category.partials.top-income, reports.partials.categories, reports.partials.category-period |
| GET / HEAD | report-data/category/avg-income/{accountList}/{categoryList}/{start_date}/{end_date} | report-data.category.avg-income | FireflyIII\Http\Controllers\Report\CategoryController@avgIncome | reports.category.partials.account-per-category, reports.category.partials.accounts, reports.category.partials.avg-expenses, reports.category.partials.avg-income, reports.category.partials.categories, reports.category.partials.top-expenses, reports.category.partials.top-income, reports.partials.categories, reports.partials.category-period |
| GET / HEAD | report-data/category/categories/{accountList}/{categoryList}/{start_date}/{end_date} | report-data.category.categories | FireflyIII\Http\Controllers\Report\CategoryController@categories | reports.category.partials.account-per-category, reports.category.partials.accounts, reports.category.partials.avg-expenses, reports.category.partials.avg-income, reports.category.partials.categories, reports.category.partials.top-expenses, reports.category.partials.top-income, reports.partials.categories, reports.partials.category-period |
| GET / HEAD | report-data/category/expenses/{accountList}/{start_date}/{end_date} | report-data.category.expenses | FireflyIII\Http\Controllers\Report\CategoryController@expenses | reports.category.partials.account-per-category, reports.category.partials.accounts, reports.category.partials.avg-expenses, reports.category.partials.avg-income, reports.category.partials.categories, reports.category.partials.top-expenses, reports.category.partials.top-income, reports.partials.categories, reports.partials.category-period |
| GET / HEAD | report-data/category/income/{accountList}/{start_date}/{end_date} | report-data.category.income | FireflyIII\Http\Controllers\Report\CategoryController@income | reports.category.partials.account-per-category, reports.category.partials.accounts, reports.category.partials.avg-expenses, reports.category.partials.avg-income, reports.category.partials.categories, reports.category.partials.top-expenses, reports.category.partials.top-income, reports.partials.categories, reports.partials.category-period |
| GET / HEAD | report-data/category/operations/{accountList}/{start_date}/{end_date} | report-data.category.operations | FireflyIII\Http\Controllers\Report\CategoryController@operations | reports.category.partials.account-per-category, reports.category.partials.accounts, reports.category.partials.avg-expenses, reports.category.partials.avg-income, reports.category.partials.categories, reports.category.partials.top-expenses, reports.category.partials.top-income, reports.partials.categories, reports.partials.category-period |
| GET / HEAD | report-data/category/top-expenses/{accountList}/{categoryList}/{start_date}/{end_date} | report-data.category.top-expenses | FireflyIII\Http\Controllers\Report\CategoryController@topExpenses | reports.category.partials.account-per-category, reports.category.partials.accounts, reports.category.partials.avg-expenses, reports.category.partials.avg-income, reports.category.partials.categories, reports.category.partials.top-expenses, reports.category.partials.top-income, reports.partials.categories, reports.partials.category-period |
| GET / HEAD | report-data/category/top-income/{accountList}/{categoryList}/{start_date}/{end_date} | report-data.category.top-income | FireflyIII\Http\Controllers\Report\CategoryController@topIncome | reports.category.partials.account-per-category, reports.category.partials.accounts, reports.category.partials.avg-expenses, reports.category.partials.avg-income, reports.category.partials.categories, reports.category.partials.top-expenses, reports.category.partials.top-income, reports.partials.categories, reports.partials.category-period |
| GET / HEAD | report-data/double/avg-expenses/{accountList}/{doubleList}/{start_date}/{end_date} | report-data.double.avg-expenses | FireflyIII\Http\Controllers\Report\DoubleController@avgExpenses | reports.double.partials.accounts, reports.double.partials.accounts-per-asset, reports.double.partials.avg-expenses, reports.double.partials.avg-income, reports.double.partials.top-expenses, reports.double.partials.top-income |
| GET / HEAD | report-data/double/avg-income/{accountList}/{doubleList}/{start_date}/{end_date} | report-data.double.avg-income | FireflyIII\Http\Controllers\Report\DoubleController@avgIncome | reports.double.partials.accounts, reports.double.partials.accounts-per-asset, reports.double.partials.avg-expenses, reports.double.partials.avg-income, reports.double.partials.top-expenses, reports.double.partials.top-income |
| GET / HEAD | report-data/double/operations/{accountList}/{doubleList}/{start_date}/{end_date} | report-data.double.operations | FireflyIII\Http\Controllers\Report\DoubleController@operations | reports.double.partials.accounts, reports.double.partials.accounts-per-asset, reports.double.partials.avg-expenses, reports.double.partials.avg-income, reports.double.partials.top-expenses, reports.double.partials.top-income |
| GET / HEAD | report-data/double/ops-asset/{accountList}/{doubleList}/{start_date}/{end_date} | report-data.double.ops-asset | FireflyIII\Http\Controllers\Report\DoubleController@operationsPerAsset | reports.double.partials.accounts, reports.double.partials.accounts-per-asset, reports.double.partials.avg-expenses, reports.double.partials.avg-income, reports.double.partials.top-expenses, reports.double.partials.top-income |
| GET / HEAD | report-data/double/top-expenses/{accountList}/{doubleList}/{start_date}/{end_date} | report-data.double.top-expenses | FireflyIII\Http\Controllers\Report\DoubleController@topExpenses | reports.double.partials.accounts, reports.double.partials.accounts-per-asset, reports.double.partials.avg-expenses, reports.double.partials.avg-income, reports.double.partials.top-expenses, reports.double.partials.top-income |
| GET / HEAD | report-data/double/top-income/{accountList}/{doubleList}/{start_date}/{end_date} | report-data.double.top-income | FireflyIII\Http\Controllers\Report\DoubleController@topIncome | reports.double.partials.accounts, reports.double.partials.accounts-per-asset, reports.double.partials.avg-expenses, reports.double.partials.avg-income, reports.double.partials.top-expenses, reports.double.partials.top-income |
| GET / HEAD | report-data/operations/expenses/{accountList}/{start_date}/{end_date} | report-data.operations.expenses | FireflyIII\Http\Controllers\Report\OperationsController@expenses | reports.partials.income-expenses, reports.partials.operations |
| GET / HEAD | report-data/operations/income/{accountList}/{start_date}/{end_date} | report-data.operations.income | FireflyIII\Http\Controllers\Report\OperationsController@income | reports.partials.income-expenses, reports.partials.operations |
| GET / HEAD | report-data/operations/operations/{accountList}/{start_date}/{end_date} | report-data.operations.operations | FireflyIII\Http\Controllers\Report\OperationsController@operations | reports.partials.income-expenses, reports.partials.operations |
| GET / HEAD | report-data/tag/account-per-tag/{accountList}/{tagList}/{start_date}/{end_date} | report-data.tag.account-per-tag | FireflyIII\Http\Controllers\Report\TagController@accountPerTag | reports.tag.partials.account-per-tag, reports.tag.partials.accounts, reports.tag.partials.avg-expenses, reports.tag.partials.avg-income, reports.tag.partials.tags, reports.tag.partials.top-expenses, reports.tag.partials.top-income |
| GET / HEAD | report-data/tag/accounts/{accountList}/{tagList}/{start_date}/{end_date} | report-data.tag.accounts | FireflyIII\Http\Controllers\Report\TagController@accounts | reports.tag.partials.account-per-tag, reports.tag.partials.accounts, reports.tag.partials.avg-expenses, reports.tag.partials.avg-income, reports.tag.partials.tags, reports.tag.partials.top-expenses, reports.tag.partials.top-income |
| GET / HEAD | report-data/tag/avg-expenses/{accountList}/{tagList}/{start_date}/{end_date} | report-data.tag.avg-expenses | FireflyIII\Http\Controllers\Report\TagController@avgExpenses | reports.tag.partials.account-per-tag, reports.tag.partials.accounts, reports.tag.partials.avg-expenses, reports.tag.partials.avg-income, reports.tag.partials.tags, reports.tag.partials.top-expenses, reports.tag.partials.top-income |
| GET / HEAD | report-data/tag/avg-income/{accountList}/{tagList}/{start_date}/{end_date} | report-data.tag.avg-income | FireflyIII\Http\Controllers\Report\TagController@avgIncome | reports.tag.partials.account-per-tag, reports.tag.partials.accounts, reports.tag.partials.avg-expenses, reports.tag.partials.avg-income, reports.tag.partials.tags, reports.tag.partials.top-expenses, reports.tag.partials.top-income |
| GET / HEAD | report-data/tag/tags/{accountList}/{tagList}/{start_date}/{end_date} | report-data.tag.tags | FireflyIII\Http\Controllers\Report\TagController@tags | reports.tag.partials.account-per-tag, reports.tag.partials.accounts, reports.tag.partials.avg-expenses, reports.tag.partials.avg-income, reports.tag.partials.tags, reports.tag.partials.top-expenses, reports.tag.partials.top-income |
| GET / HEAD | report-data/tag/top-expenses/{accountList}/{tagList}/{start_date}/{end_date} | report-data.tag.top-expenses | FireflyIII\Http\Controllers\Report\TagController@topExpenses | reports.tag.partials.account-per-tag, reports.tag.partials.accounts, reports.tag.partials.avg-expenses, reports.tag.partials.avg-income, reports.tag.partials.tags, reports.tag.partials.top-expenses, reports.tag.partials.top-income |
| GET / HEAD | report-data/tag/top-income/{accountList}/{tagList}/{start_date}/{end_date} | report-data.tag.top-income | FireflyIII\Http\Controllers\Report\TagController@topIncome | reports.tag.partials.account-per-tag, reports.tag.partials.accounts, reports.tag.partials.avg-expenses, reports.tag.partials.avg-income, reports.tag.partials.tags, reports.tag.partials.top-expenses, reports.tag.partials.top-income |
| GET / HEAD | reports | reports.index | FireflyIII\Http\Controllers\ReportController@index | error, reports.index |
| POST | reports | reports.index.post | FireflyIII\Http\Controllers\ReportController@postIndex | error, reports.index |
| GET / HEAD | reports/audit/{accountList}/{start_date}/{end_date} | reports.report.audit | FireflyIII\Http\Controllers\ReportController@auditReport | error, reports.index |
| GET / HEAD | reports/budget/{accountList}/{budgetList}/{start_date}/{end_date} | reports.report.budget | FireflyIII\Http\Controllers\ReportController@budgetReport | error, reports.index |
| GET / HEAD | reports/category/{accountList}/{categoryList}/{start_date}/{end_date} | reports.report.category | FireflyIII\Http\Controllers\ReportController@categoryReport | error, reports.index |
| GET / HEAD | reports/default/{accountList}/{start_date}/{end_date} | reports.report.default | FireflyIII\Http\Controllers\ReportController@defaultReport | error, reports.index |
| GET / HEAD | reports/double/{accountList}/{doubleList}/{start_date}/{end_date} | reports.report.double | FireflyIII\Http\Controllers\ReportController@doubleReport | error, reports.index |
| GET / HEAD | reports/options/{reportType} | reports.options | FireflyIII\Http\Controllers\ReportController@options | error, reports.index |
| GET / HEAD | reports/tag/{accountList}/{tagList}/{start_date}/{end_date} | reports.report.tag | FireflyIII\Http\Controllers\ReportController@tagReport | error, reports.index |
| GET / HEAD | routes | routes | FireflyIII\Http\Controllers\DebugController@routes | debug, partials.debug-table, test.api-test |
| GET / HEAD | rule-groups/create | rule-groups.create | FireflyIII\Http\Controllers\RuleGroup\CreateController@create | rules.rule-group.create |
| GET / HEAD | rule-groups/delete/{ruleGroup} | rule-groups.delete | FireflyIII\Http\Controllers\RuleGroup\DeleteController@delete | rules.rule-group.delete |
| POST | rule-groups/destroy/{ruleGroup} | rule-groups.destroy | FireflyIII\Http\Controllers\RuleGroup\DeleteController@destroy | rules.rule-group.delete |
| GET / HEAD | rule-groups/edit/{ruleGroup} | rule-groups.edit | FireflyIII\Http\Controllers\RuleGroup\EditController@edit | rules.rule-group.edit |
| POST | rule-groups/execute/{ruleGroup} | rule-groups.execute | FireflyIII\Http\Controllers\RuleGroup\ExecutionController@execute | rules.rule-group.select-transactions |
| POST | rule-groups/move | rule-groups.move | FireflyIII\Http\Controllers\RuleGroup\EditController@moveGroup | rules.rule-group.edit |
| GET / HEAD | rule-groups/select/{ruleGroup} | rule-groups.select-transactions | FireflyIII\Http\Controllers\RuleGroup\ExecutionController@selectTransactions | rules.rule-group.select-transactions |
| POST | rule-groups/store | rule-groups.store | FireflyIII\Http\Controllers\RuleGroup\CreateController@store | rules.rule-group.create |
| POST | rule-groups/update/{ruleGroup} | rule-groups.update | FireflyIII\Http\Controllers\RuleGroup\EditController@update | rules.rule-group.edit |
| GET / HEAD | rules | rules.index | FireflyIII\Http\Controllers\Rule\IndexController@index | rules.index |
| GET / HEAD | rules/create-from-bill/{bill} | rules.create-from-bill | FireflyIII\Http\Controllers\Rule\CreateController@createFromBill | rules.rule.create |
| GET / HEAD | rules/create-from-journal/{tj} | rules.create-from-journal | FireflyIII\Http\Controllers\Rule\CreateController@createFromJournal | rules.rule.create |
| GET / HEAD | rules/create/{ruleGroup?} | rules.create | FireflyIII\Http\Controllers\Rule\CreateController@create | rules.rule.create |
| GET / HEAD | rules/delete/{rule} | rules.delete | FireflyIII\Http\Controllers\Rule\DeleteController@delete | rules.rule.delete |
| POST | rules/destroy/{rule} | rules.destroy | FireflyIII\Http\Controllers\Rule\DeleteController@destroy | rules.rule.delete |
| POST | rules/duplicate | rules.duplicate | FireflyIII\Http\Controllers\Rule\CreateController@duplicate | rules.rule.create |
| GET / HEAD | rules/edit/{rule} | rules.edit | FireflyIII\Http\Controllers\Rule\EditController@edit | rules.partials.trigger, rules.rule.edit |
| POST | rules/execute/{rule} | rules.execute | FireflyIII\Http\Controllers\Rule\SelectController@execute | list.journals-array-tiny, rules.rule.select-transactions |
| POST | rules/move-rule/{rule}/{ruleGroup} | rules.move-rule | FireflyIII\Http\Controllers\Rule\IndexController@moveRule | rules.index |
| GET / HEAD | rules/search/{rule} | rules.search | FireflyIII\Http\Controllers\Rule\IndexController@search | rules.index |
| GET / HEAD | rules/select/{rule} | rules.select-transactions | FireflyIII\Http\Controllers\Rule\SelectController@selectTransactions | list.journals-array-tiny, rules.rule.select-transactions |
| POST | rules/store | rules.store | FireflyIII\Http\Controllers\Rule\CreateController@store | rules.rule.create |
| GET / HEAD | rules/test | rules.test-triggers | FireflyIII\Http\Controllers\Rule\SelectController@testTriggers | list.journals-array-tiny, rules.rule.select-transactions |
| GET / HEAD | rules/test-rule/{rule} | rules.test-triggers-rule | FireflyIII\Http\Controllers\Rule\SelectController@testTriggersByRule | list.journals-array-tiny, rules.rule.select-transactions |
| POST | rules/update/{rule} | rules.update | FireflyIII\Http\Controllers\Rule\EditController@update | rules.partials.trigger, rules.rule.edit |
| GET / HEAD | sanctum/csrf-cookie | sanctum.csrf-cookie | Laravel\Sanctum\Http\Controllers\CsrfCookieController@show |  |
| GET / HEAD | search | search.index | FireflyIII\Http\Controllers\SearchController@index | search.index, search.search |
| GET / HEAD / POST / PUT / PATCH / DELETE / OPTIONS | search/search | search.search | FireflyIII\Http\Controllers\SearchController@search | search.index, search.search |
| GET / HEAD | settings | settings.index | FireflyIII\Http\Controllers\Admin\HomeController@index | settings.index |
| GET / HEAD | settings/configuration | settings.configuration.index | FireflyIII\Http\Controllers\Admin\ConfigurationController@index | settings.configuration.index |
| POST | settings/configuration | settings.configuration.index.post | FireflyIII\Http\Controllers\Admin\ConfigurationController@postIndex | settings.configuration.index |
| GET / HEAD | settings/links | settings.links.index | FireflyIII\Http\Controllers\Admin\LinkController@index | settings.link.create, settings.link.delete, settings.link.edit, settings.link.index, settings.link.show |
| GET / HEAD | settings/links/create | settings.links.create | FireflyIII\Http\Controllers\Admin\LinkController@create | settings.link.create, settings.link.delete, settings.link.edit, settings.link.index, settings.link.show |
| GET / HEAD | settings/links/delete/{linkType} | settings.links.delete | FireflyIII\Http\Controllers\Admin\LinkController@delete | settings.link.create, settings.link.delete, settings.link.edit, settings.link.index, settings.link.show |
| POST | settings/links/destroy/{linkType} | settings.links.destroy | FireflyIII\Http\Controllers\Admin\LinkController@destroy | settings.link.create, settings.link.delete, settings.link.edit, settings.link.index, settings.link.show |
| GET / HEAD | settings/links/edit/{linkType} | settings.links.edit | FireflyIII\Http\Controllers\Admin\LinkController@edit | settings.link.create, settings.link.delete, settings.link.edit, settings.link.index, settings.link.show |
| GET / HEAD | settings/links/show/{linkType} | settings.links.show | FireflyIII\Http\Controllers\Admin\LinkController@show | settings.link.create, settings.link.delete, settings.link.edit, settings.link.index, settings.link.show |
| POST | settings/links/store | settings.links.store | FireflyIII\Http\Controllers\Admin\LinkController@store | settings.link.create, settings.link.delete, settings.link.edit, settings.link.index, settings.link.show |
| POST | settings/links/update/{linkType} | settings.links.update | FireflyIII\Http\Controllers\Admin\LinkController@update | settings.link.create, settings.link.delete, settings.link.edit, settings.link.index, settings.link.show |
| POST | settings/notifications | settings.notification.post | FireflyIII\Http\Controllers\Admin\NotificationController@postIndex | settings.notifications.index |
| GET / HEAD | settings/notifications | settings.notification.index | FireflyIII\Http\Controllers\Admin\NotificationController@index | settings.notifications.index |
| POST | settings/notifications/test | settings.notification.test | FireflyIII\Http\Controllers\Admin\NotificationController@testNotification | settings.notifications.index |
| POST | settings/test-message | settings.test-message | FireflyIII\Http\Controllers\Admin\HomeController@testMessage | settings.index |
| GET / HEAD | settings/update-check | settings.update-check | FireflyIII\Http\Controllers\Admin\UpdateController@index | settings.update.index |
| POST | settings/update-check | settings.update-check.post | FireflyIII\Http\Controllers\Admin\UpdateController@post | settings.update.index |
| GET / HEAD / POST / PUT / PATCH / DELETE / OPTIONS | settings/update-check/manual | settings.update-check.manual | FireflyIII\Http\Controllers\Admin\UpdateController@updateCheck | settings.update.index |
| GET / HEAD | settings/users | settings.users | FireflyIII\Http\Controllers\Admin\UserController@index | settings.users.delete, settings.users.edit, settings.users.index, settings.users.show |
| POST | settings/users/delete-invite/{invitedUser} | settings.users.delete-invite | FireflyIII\Http\Controllers\Admin\UserController@deleteInvite | settings.users.delete, settings.users.edit, settings.users.index, settings.users.show |
| GET / HEAD | settings/users/delete/{user} | settings.users.delete | FireflyIII\Http\Controllers\Admin\UserController@delete | settings.users.delete, settings.users.edit, settings.users.index, settings.users.show |
| POST | settings/users/destroy/{user} | settings.users.destroy | FireflyIII\Http\Controllers\Admin\UserController@destroy | settings.users.delete, settings.users.edit, settings.users.index, settings.users.show |
| GET / HEAD | settings/users/edit/{user} | settings.users.edit | FireflyIII\Http\Controllers\Admin\UserController@edit | settings.users.delete, settings.users.edit, settings.users.index, settings.users.show |
| POST | settings/users/invite | settings.users.invite | FireflyIII\Http\Controllers\Admin\UserController@invite | settings.users.delete, settings.users.edit, settings.users.index, settings.users.show |
| GET / HEAD | settings/users/show/{user} | settings.users.show | FireflyIII\Http\Controllers\Admin\UserController@show | settings.users.delete, settings.users.edit, settings.users.index, settings.users.show |
| POST | settings/users/update/{user} | settings.users.update | FireflyIII\Http\Controllers\Admin\UserController@update | settings.users.delete, settings.users.edit, settings.users.index, settings.users.show |
| GET / HEAD | subscriptions | subscriptions.index | FireflyIII\Http\Controllers\Bill\IndexController@index | bills.index |
| GET / HEAD | subscriptions/create | subscriptions.create | FireflyIII\Http\Controllers\Bill\CreateController@create | bills.create |
| GET / HEAD | subscriptions/delete/{bill} | subscriptions.delete | FireflyIII\Http\Controllers\Bill\DeleteController@delete | bills.delete |
| POST | subscriptions/destroy/{bill} | subscriptions.destroy | FireflyIII\Http\Controllers\Bill\DeleteController@destroy | bills.delete |
| GET / HEAD | subscriptions/edit/{bill} | subscriptions.edit | FireflyIII\Http\Controllers\Bill\EditController@edit | bills.edit |
| POST | subscriptions/rescan/{bill} | subscriptions.rescan | FireflyIII\Http\Controllers\Bill\ShowController@rescan | bills.show |
| POST | subscriptions/set-order/{bill} | subscriptions.set-order | FireflyIII\Http\Controllers\Bill\IndexController@setOrder | bills.index |
| GET / HEAD | subscriptions/show/{bill?} | subscriptions.show | FireflyIII\Http\Controllers\Bill\ShowController@show | bills.show |
| POST | subscriptions/store | subscriptions.store | FireflyIII\Http\Controllers\Bill\CreateController@store | bills.create |
| POST | subscriptions/update/{bill} | subscriptions.update | FireflyIII\Http\Controllers\Bill\EditController@update | bills.edit |
| GET / HEAD | tags | tags.index | FireflyIII\Http\Controllers\TagController@index | tags.create, tags.delete, tags.edit, tags.index, tags.show |
| GET / HEAD | tags/create | tags.create | FireflyIII\Http\Controllers\TagController@create | tags.create, tags.delete, tags.edit, tags.index, tags.show |
| GET / HEAD | tags/delete/{tag} | tags.delete | FireflyIII\Http\Controllers\TagController@delete | tags.create, tags.delete, tags.edit, tags.index, tags.show |
| POST | tags/destroy/{tag} | tags.destroy | FireflyIII\Http\Controllers\TagController@destroy | tags.create, tags.delete, tags.edit, tags.index, tags.show |
| GET / HEAD | tags/edit/{tag} | tags.edit | FireflyIII\Http\Controllers\TagController@edit | tags.create, tags.delete, tags.edit, tags.index, tags.show |
| POST | tags/mass-destroy | tags.mass-destroy | FireflyIII\Http\Controllers\TagController@massDestroy | tags.create, tags.delete, tags.edit, tags.index, tags.show |
| GET / HEAD | tags/show/{tagOrId}/all | tags.show.all | FireflyIII\Http\Controllers\TagController@showAll | tags.create, tags.delete, tags.edit, tags.index, tags.show |
| GET / HEAD | tags/show/{tagOrId}/{start_date?}/{end_date?} | tags.show | FireflyIII\Http\Controllers\TagController@show | tags.create, tags.delete, tags.edit, tags.index, tags.show |
| POST | tags/store | tags.store | FireflyIII\Http\Controllers\TagController@store | tags.create, tags.delete, tags.edit, tags.index, tags.show |
| POST | tags/update/{tag} | tags.update | FireflyIII\Http\Controllers\TagController@update | tags.create, tags.delete, tags.edit, tags.index, tags.show |
| GET / HEAD | transactions/bulk/edit/{journalList?} | transactions.bulk.edit | FireflyIII\Http\Controllers\Transaction\BulkController@edit | transactions.bulk.edit |
| POST | transactions/bulk/update | transactions.bulk.update | FireflyIII\Http\Controllers\Transaction\BulkController@update | transactions.bulk.edit |
| POST | transactions/clone | transactions.clone | FireflyIII\Http\Controllers\Transaction\CreateController@cloneGroup | transactions.create |
| GET / HEAD | transactions/convert/{transactionType}/{transactionGroup} | transactions.convert.index | FireflyIII\Http\Controllers\Transaction\ConvertController@index | transactions.convert |
| POST | transactions/convert/{transactionType}/{transactionGroup} | transactions.convert.index.post | FireflyIII\Http\Controllers\Transaction\ConvertController@postIndex | transactions.convert |
| GET / HEAD | transactions/create/{objectType} | transactions.create | FireflyIII\Http\Controllers\Transaction\CreateController@create | transactions.create |
| GET / HEAD | transactions/debug/{transactionGroup} | transactions.debug | FireflyIII\Http\Controllers\Transaction\ShowController@debugShow | transactions.show |
| GET / HEAD | transactions/delete/{transactionGroup} | transactions.delete | FireflyIII\Http\Controllers\Transaction\DeleteController@delete | transactions.delete |
| POST | transactions/destroy/{transactionGroup} | transactions.destroy | FireflyIII\Http\Controllers\Transaction\DeleteController@destroy | transactions.delete |
| GET / HEAD | transactions/edit/{transactionGroup} | transactions.edit | FireflyIII\Http\Controllers\Transaction\EditController@edit | transactions.edit |
| GET / HEAD | transactions/link/delete/{journalLink} | transactions.link.delete | FireflyIII\Http\Controllers\Transaction\LinkController@delete | transactions.links.delete, transactions.links.modal |
| POST | transactions/link/destroy/{journalLink} | transactions.link.destroy | FireflyIII\Http\Controllers\Transaction\LinkController@destroy | transactions.links.delete, transactions.links.modal |
| GET / HEAD | transactions/link/modal/{tj} | transactions.link.modal | FireflyIII\Http\Controllers\Transaction\LinkController@modal | transactions.links.delete, transactions.links.modal |
| POST | transactions/link/store/{tj} | transactions.link.store | FireflyIII\Http\Controllers\Transaction\LinkController@store | transactions.links.delete, transactions.links.modal |
| POST | transactions/link/switch | transactions.link.switch | FireflyIII\Http\Controllers\Transaction\LinkController@switchLink | transactions.links.delete, transactions.links.modal |
| GET / HEAD | transactions/mass/delete/{journalList?} | transactions.mass.delete | FireflyIII\Http\Controllers\Transaction\MassController@delete | transactions.mass.delete, transactions.mass.edit |
| POST | transactions/mass/destroy | transactions.mass.destroy | FireflyIII\Http\Controllers\Transaction\MassController@destroy | transactions.mass.delete, transactions.mass.edit |
| GET / HEAD | transactions/mass/edit/{journalList?} | transactions.mass.edit | FireflyIII\Http\Controllers\Transaction\MassController@edit | transactions.mass.delete, transactions.mass.edit |
| POST | transactions/mass/update | transactions.mass.update | FireflyIII\Http\Controllers\Transaction\MassController@update | transactions.mass.delete, transactions.mass.edit |
| GET / HEAD | transactions/show/{transactionGroup?} | transactions.show | FireflyIII\Http\Controllers\Transaction\ShowController@show | transactions.show |
| POST | transactions/store | transactions.store | FireflyIII\Http\Controllers\Transaction\CreateController@store | transactions.create |
| POST | transactions/unreconcile/{tj} | transactions.unreconcile | FireflyIII\Http\Controllers\Transaction\EditController@unreconcile | transactions.edit |
| POST | transactions/update | transactions.update | FireflyIII\Http\Controllers\Transaction\EditController@update | transactions.edit |
| GET / HEAD | transactions/{objectType}/all | transactions.index.all | FireflyIII\Http\Controllers\Transaction\IndexController@indexAll | transactions.index |
| GET / HEAD | transactions/{objectType}/{start_date?}/{end_date?} | transactions.index | FireflyIII\Http\Controllers\Transaction\IndexController@index | transactions.index |
| GET / HEAD | two-factor/lost | two-factor.lost | FireflyIII\Http\Controllers\Auth\TwoFactorController@lostTwoFactor | auth.lost-two-factor |
| POST | two-factor/submit | two-factor.submit | FireflyIII\Http\Controllers\Auth\TwoFactorController@submitMFA | auth.lost-two-factor |
| GET / HEAD | v1/jscript/accounts | javascript.accounts | FireflyIII\Http\Controllers\JavascriptController@accounts | javascript.accounts, javascript.currencies, javascript.variables, v2.javascript.variables |
| GET / HEAD | v1/jscript/currencies | javascript.currencies | FireflyIII\Http\Controllers\JavascriptController@currencies | javascript.accounts, javascript.currencies, javascript.variables, v2.javascript.variables |
| GET / HEAD | v1/jscript/variables | javascript.variables | FireflyIII\Http\Controllers\JavascriptController@variables | javascript.accounts, javascript.currencies, javascript.variables, v2.javascript.variables |
| GET / HEAD | v2/jscript/variables | javascript.v2.variables | FireflyIII\Http\Controllers\JavascriptController@variablesV2 | javascript.accounts, javascript.currencies, javascript.variables, v2.javascript.variables |
| GET / HEAD | webhooks/create | webhooks.create | FireflyIII\Http\Controllers\Webhooks\CreateController@index | webhooks.create |
| GET / HEAD | webhooks/delete/{webhook} | webhooks.delete | FireflyIII\Http\Controllers\Webhooks\DeleteController@index | webhooks.delete |
| GET / HEAD | webhooks/edit/{webhook} | webhooks.edit | FireflyIII\Http\Controllers\Webhooks\EditController@index | webhooks.edit |
| GET / HEAD | webhooks/index | webhooks.index | FireflyIII\Http\Controllers\Webhooks\IndexController@index | webhooks.index |
| GET / HEAD | webhooks/show/{webhook} | webhooks.show | FireflyIII\Http\Controllers\Webhooks\ShowController@index | webhooks.show |
