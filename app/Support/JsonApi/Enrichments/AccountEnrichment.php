<?php

/*
 * AccountEnricher.php
 * Copyright (c) 2024 james@firefly-iii.org.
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

namespace FireflyIII\Support\JsonApi\Enrichments;

use Carbon\Carbon;
use FireflyIII\Enums\TransactionTypeEnum;
use FireflyIII\Exceptions\FireflyException;
use FireflyIII\Helpers\Collector\GroupCollectorInterface;
use FireflyIII\Models\Account;
use FireflyIII\Models\AccountMeta;
use FireflyIII\Models\AccountType;
use FireflyIII\Models\Location;
use FireflyIII\Models\Note;
use FireflyIII\Models\ObjectGroup;
use FireflyIII\Models\TransactionCurrency;
use FireflyIII\Models\UserGroup;
use FireflyIII\Support\Facades\Amount;
use FireflyIII\Support\Facades\Steam;
use FireflyIII\Support\Http\Api\ExchangeRateConverter;
use FireflyIII\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Override;

/**
 * Class AccountEnrichment
 *
 * This class "enriches" accounts and adds data from other tables and models to each account model.
 */
final class AccountEnrichment implements EnrichmentInterface
{
    private array $accountTypeIds        = [];
    private array $accountTypes          = [];
    private array $balances              = [];
    private Collection $collection;
    private readonly bool $convertToPrimary;
    private array       $currencies      = [];
    private ?Carbon $date                = null;
    private ?Carbon $end                 = null;
    private array       $endBalances     = [];
    private array       $ids             = [];
    private array       $lastActivities  = [];
    private array       $locations       = [];
    private array       $mappedObjects   = [];
    private array       $meta            = [];
    private array       $notes           = [];
    private array       $objectGroups    = [];
    private array       $openingBalances = [];
    private readonly TransactionCurrency $primaryCurrency;
    private array       $sort            = [];
    private ?Carbon $start               = null;
    private array       $startBalances   = [];
    private User $user;
    private UserGroup $userGroup;

    /**
     * TODO The account enricher must do conversion from and to the primary currency.
     */
    public function __construct()
    {
        $this->primaryCurrency  = Amount::getPrimaryCurrency();
        $this->convertToPrimary = Amount::convertToPrimary();
    }

    #[Override]
    /**
     * Do the actual enrichment.
     */
    public function enrich(Collection $collection): Collection
    {
        // Log::debug(sprintf('Now doing account enrichment for %d account(s)', $collection->count()));

        // prep local fields
        $this->collection = $collection;
        $this->collectIds();
        $this->getAccountTypes();
        $this->collectMetaData();
        $this->collectNotes();
        $this->collectLastActivities();
        $this->collectLocations();
        $this->collectOpeningBalances();
        $this->collectObjectGroups();
        $this->collectBalances();
        $this->appendCollectedData();
        $this->sortData();

        return $this->collection;
    }

    #[Override]
    public function enrichSingle(array|Model $model): Account|array
    {
        Log::debug(__METHOD__);
        $collection = new Collection()->push($model);
        $collection = $this->enrich($collection);

        return $collection->first();
    }

    public function getDate(): Carbon
    {
        if (!$this->date instanceof Carbon) {
            return now();
        }

        return $this->date;
    }

    public function setDate(?Carbon $date): void
    {
        if ($date instanceof Carbon) {
            $date->endOfDay();
            Log::debug(sprintf('Date is now %s', $date->toW3cString()));
        }
        $this->date = $date;
    }

    public function setEnd(?Carbon $end): void
    {
        $this->end = $end;
    }

    public function setSort(array $sort): void
    {
        $this->sort = $sort;
    }

    public function setStart(?Carbon $start): void
    {
        $this->start = $start;
    }

    #[Override]
    public function setUser(User $user): void
    {
        $this->user      = $user;
        $this->userGroup = $user->userGroup;
    }

    #[Override]
    public function setUserGroup(UserGroup $userGroup): void
    {
        $this->userGroup = $userGroup;
    }

    private function appendCollectedData(): void
    {
        $this->collection = $this->collection->map(function (Account $item): Account {
            $id                           = (int) $item->id;
            $item->full_account_type      = $this->accountTypes[(int) $item->account_type_id] ?? null;
            $meta                         = [
                'currency'               => null,
                'location'               => ['latitude' => null, 'longitude' => null, 'zoom_level' => null],
                'object_group_id'        => null,
                'object_group_order'     => null,
                'object_group_title'     => null,
                'opening_balance_date'   => null,
                'opening_balance_amount' => null,
                'account_number'         => null,
                'notes'                  => $this->notes[$id] ?? null,
                'last_activity'          => $this->lastActivities[$id] ?? null,
            ];

            // add object group if available
            if (array_key_exists($id, $this->mappedObjects)) {
                $key                        = $this->mappedObjects[$id];
                $meta['object_group_id']    = (string) $this->objectGroups[$key]['id'];
                $meta['object_group_title'] = $this->objectGroups[$key]['title'];
                $meta['object_group_order'] = $this->objectGroups[$key]['order'];
            }

            // if location, add location:
            if (array_key_exists($id, $this->locations)) {
                $meta['location'] = $this->locations[$id];
            }

            if (array_key_exists($id, $this->meta)) {
                foreach ($this->meta[$id] as $name => $value) {
                    $meta[$name] = $value;
                }
            }
            // also add currency, if present.
            if (array_key_exists('currency_id', $meta)) {
                $currencyId       = (int) $meta['currency_id'];
                $meta['currency'] = $this->currencies[$currencyId];
            }

            if (array_key_exists($id, $this->openingBalances)) {
                $meta['opening_balance_date']   = $this->openingBalances[$id]['date'];
                $meta['opening_balance_amount'] = $this->openingBalances[$id]['amount'];
            }

            // add balances
            // get currencies:
            $currency                     = $this->primaryCurrency; // assume primary currency
            if (null !== $meta['currency']) {
                $currency = $meta['currency'];
            }

            // get the current balance:
            $date                         = $this->getDate();
            // $finalBalance            = Steam::finalAccountBalance($item, $date, $this->primaryCurrency, $this->convertToPrimary);
            $finalBalance                 = $this->balances[$id];
            $balanceDifference            = $this->getBalanceDifference($id, $currency);
            // Log::debug(sprintf('Call finalAccountBalance(%s) with date/time "%s"', var_export($this->convertToPrimary, true), $date->toIso8601String()), $finalBalance);

            // collect current balances:
            $currentBalance               = Steam::bcround($finalBalance[$currency->code] ?? '0', $currency->decimal_places);
            $openingBalance               = Steam::bcround($meta['opening_balance_amount'] ?? '0', $currency->decimal_places);
            $virtualBalance               = Steam::bcround($item->virtual_balance ?? '0', $currency->decimal_places);
            $debtAmount                   = $meta['current_debt'] ?? null;

            // set some pc_ default values to NULL:
            $pcCurrentBalance             = null;
            $pcOpeningBalance             = null;
            $pcVirtualBalance             = null;
            $pcDebtAmount                 = null;
            $pcBalanceDifference          = null;

            // convert to primary currency if needed:
            if ($this->convertToPrimary && $currency->id !== $this->primaryCurrency->id) {
                Log::debug(sprintf('Convert to primary, from %s to %s', $currency->code, $this->primaryCurrency->code));
                $converter           = new ExchangeRateConverter();
                $pcCurrentBalance    = $converter->convert($currency, $this->primaryCurrency, $date, $currentBalance);
                $pcOpeningBalance    = $converter->convert($currency, $this->primaryCurrency, $date, $openingBalance);
                $pcVirtualBalance    = $converter->convert($currency, $this->primaryCurrency, $date, $virtualBalance);
                $pcBalanceDifference = null === $balanceDifference ? null : $converter->convert($currency, $this->primaryCurrency, $date, $balanceDifference);
                $pcDebtAmount        = null === $debtAmount ? null : $converter->convert($currency, $this->primaryCurrency, $date, $debtAmount);
            }
            if ($this->convertToPrimary && $currency->id === $this->primaryCurrency->id) {
                $pcCurrentBalance    = $currentBalance;
                $pcOpeningBalance    = $openingBalance;
                $pcVirtualBalance    = $virtualBalance;
                $pcBalanceDifference = $balanceDifference;
                $pcDebtAmount        = $debtAmount;
            }

            // set opening balance(s) to NULL if the date is null
            if (null === $meta['opening_balance_date']) {
                $openingBalance   = null;
                $pcOpeningBalance = null;
            }
            $meta['current_balance_date'] = $this->getDate();
            $meta['balances']             = [
                'current_balance'       => $currentBalance,
                'pc_current_balance'    => $pcCurrentBalance,
                'opening_balance'       => $openingBalance,
                'pc_opening_balance'    => $pcOpeningBalance,
                'virtual_balance'       => $virtualBalance,
                'pc_virtual_balance'    => $pcVirtualBalance,
                'debt_amount'           => $debtAmount,
                'pc_debt_amount'        => $pcDebtAmount,
                'balance_difference'    => $balanceDifference,
                'pc_balance_difference' => $pcBalanceDifference,
            ];
            // end add balances
            $item->meta                   = $meta;

            return $item;
        });
    }

    private function collectBalances(): void
    {
        $this->balances = Steam::accountsBalancesOptimized($this->collection, $this->getDate(), $this->primaryCurrency, $this->convertToPrimary);
        if ($this->start instanceof Carbon && $this->end instanceof Carbon) {
            [$this->startBalances, $this->endBalances] = Steam::accountsBalancesInRange(
                $this->collection,
                $this->start,
                $this->end,
                $this->primaryCurrency,
                $this->convertToPrimary
            );
        }
    }

    private function collectIds(): void
    {
        /** @var Account $account */
        foreach ($this->collection as $account) {
            $this->ids[]            = (int) $account->id;
            $this->accountTypeIds[] = (int) $account->account_type_id;
        }
        $this->ids            = array_unique($this->ids);
        $this->accountTypeIds = array_unique($this->accountTypeIds);
    }

    private function collectLastActivities(): void
    {
        $this->lastActivities = Steam::getLastActivities($this->ids);
    }

    private function collectLocations(): void
    {
        $locations = Location::query()
            ->whereIn('locatable_id', $this->ids)
            ->where('locatable_type', Account::class)
            ->get(['locations.locatable_id', 'locations.latitude', 'locations.longitude', 'locations.zoom_level'])
            ->toArray()
        ;
        foreach ($locations as $location) {
            $this->locations[(int) $location['locatable_id']] = [
                'latitude'   => (float) $location['latitude'],
                'longitude'  => (float) $location['longitude'],
                'zoom_level' => (int) $location['zoom_level'],
            ];
        }

        //        Log::debug(sprintf('Enrich with %d locations(s)', count($this->locations)));
    }

    private function collectMetaData(): void
    {
        $set                 = AccountMeta::query()
            ->whereIn('name', [
                'is_multi_currency',
                'is_payment_processor',
                'include_net_worth',
                'currency_id',
                'account_role',
                'account_number',
                'BIC',
                'liability_direction',
                'interest',
                'interest_period',
                'current_debt',
                'cc_monthly_payment_date',
                'cc_type',
            ])
            ->whereIn('account_id', $this->ids)
            ->get(['account_meta.id', 'account_meta.account_id', 'account_meta.name', 'account_meta.data'])
            ->toArray()
        ;

        /** @var array $entry */
        foreach ($set as $entry) {
            $this->meta[(int) $entry['account_id']][$entry['name']] = (string) $entry['data'];
            if ('currency_id' === $entry['name']) {
                $this->currencies[(int) $entry['data']] = true;
            }
        }
        if (count($this->currencies) > 0) {
            $currencies = TransactionCurrency::query()->whereIn('id', array_keys($this->currencies))->get();
            foreach ($currencies as $currency) {
                $this->currencies[(int) $currency->id] = $currency;
            }
        }
        $this->currencies[0] = $this->primaryCurrency;
        foreach ($this->currencies as $id => $currency) {
            if (true === $currency) {
                throw new FireflyException(sprintf('Currency #%d not found.', $id));
            }
        }
    }

    private function collectNotes(): void
    {
        $notes = Note::query()
            ->whereIn('noteable_id', $this->ids)
            ->whereNotNull('notes.text')
            ->where('notes.text', '!=', '')
            ->where('noteable_type', Account::class)
            ->get(['notes.noteable_id', 'notes.text'])
            ->toArray()
        ;
        foreach ($notes as $note) {
            $this->notes[(int) $note['noteable_id']] = (string) $note['text'];
        }

        //        Log::debug(sprintf('Enrich with %d note(s)', count($this->notes)));
    }

    private function collectObjectGroups(): void
    {
        $set    = DB::table('object_groupables')
            ->whereIn('object_groupable_id', $this->ids)
            ->where('object_groupable_type', Account::class)
            ->get(['object_groupable_id', 'object_group_id'])
        ;

        $ids    = array_unique($set->pluck('object_group_id')->toArray());

        foreach ($set as $entry) {
            $this->mappedObjects[(int) $entry->object_groupable_id] = (int) $entry->object_group_id;
        }

        $groups = ObjectGroup::query()->whereIn('id', $ids)->get(['id', 'title', 'order'])->toArray();
        foreach ($groups as $group) {
            $group['id']                      = (int) $group['id'];
            $group['order']                   = (int) $group['order'];
            $this->objectGroups[$group['id']] = $group;
        }
    }

    private function collectOpeningBalances(): void
    {
        // use new group collector:
        /** @var GroupCollectorInterface $collector */
        $collector = app(GroupCollectorInterface::class);
        $collector
            ->setUser($this->user)
            ->setUserGroup($this->userGroup)
            ->setAccounts($this->collection)
            ->withAccountInformation()
            ->setTypes([TransactionTypeEnum::OPENING_BALANCE->value])
        ;
        $journals  = $collector->getExtractedJournals();
        foreach ($journals as $journal) {
            $this->openingBalances[(int) $journal['source_account_id']]      = ['amount' => Steam::negative($journal['amount']), 'date' => $journal['date']];
            $this->openingBalances[(int) $journal['destination_account_id']] = ['amount' => Steam::positive($journal['amount']), 'date' => $journal['date']];
        }
    }

    private function getAccountTypes(): void
    {
        $types = AccountType::query()->whereIn('id', $this->accountTypeIds)->get();

        /** @var AccountType $type */
        foreach ($types as $type) {
            $this->accountTypes[(int) $type->id] = $type->type;
        }
    }

    private function getBalanceDifference(int $id, TransactionCurrency $currency): ?string
    {
        if (!$this->start instanceof Carbon || !$this->end instanceof Carbon) {
            return null;
        }
        $startBalance = $this->startBalances[$id] ?? [];
        $endBalance   = $this->endBalances[$id] ?? [];
        if (0 === count($startBalance) || 0 === count($endBalance)) {
            return null;
        }
        $start        = $startBalance[$currency->code] ?? '0';
        $end          = $endBalance[$currency->code] ?? '0';

        return bcsub($end, $start);
    }

    private function sortData(): void
    {
        $dbParams = config('firefly.allowed_db_sort_parameters.Account', []);

        /** @var array $parameter */
        foreach ($this->sort as $parameter) {
            if (in_array($parameter[0], $dbParams, true)) {
                continue;
            }
            $field = $parameter[0];

            switch ($field) {
                default:
                    throw new FireflyException(sprintf('Account enrichment cannot sort on field "%s"', $field));

                case 'account_number':
                case 'liability_direction':
                    $this->collection = $this->collection->sortBy(
                        static fn (Account $account) => $account->meta[$field] ?? '',
                        SORT_REGULAR,
                        'desc' === $parameter[1]
                    );

                    break;

                case 'liability_interest':
                    $this->collection = $this->collection->sortBy(
                        static fn (Account $account) => (float) ($account->meta['interest'] ?? 0.0),
                        SORT_NUMERIC,
                        'desc' === $parameter[1]
                    );

                    break;

                case 'role':
                    $this->collection = $this->collection->sortBy(
                        static fn (Account $account) => $account->meta['account_role'] ?? '',
                        SORT_REGULAR,
                        'desc' === $parameter[1]
                    );

                    break;

                case 'account_number_and_iban':
                    $this->collection = $this->collection->sortBy(
                        static fn (Account $account) => sprintf('%s-%s', $account->iban, $account->meta['account_number']),
                        SORT_REGULAR,
                        'desc' === $parameter[1]
                    );

                    break;

                case 'last_activity':
                    $this->collection = $this->collection->sortBy(
                        static fn (Account $account) => null === $account->meta['last_activity']
                            ? '0000-00-00 00:00:00'
                            : $account->meta['last_activity']->format('Y-m-d H:i:s'),
                        SORT_REGULAR,
                        'desc' === $parameter[1]
                    );

                    break;

                case 'current_balance':
                case 'pc_current_balance':
                case 'debt_amount':
                case 'pc_debt_amount':
                case 'balance_difference':
                case 'pc_balance_difference':
                    $this->collection = $this->collection->sortBy(
                        static fn (Account $account) => $account->meta['balances'][$parameter[0]] ?? '0',
                        SORT_NUMERIC,
                        'desc' === $parameter[1]
                    );

                    break;
            }
        }
    }
}
