<?php

/**
 * PreferencesController.php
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

namespace FireflyIII\Http\Controllers;

use Carbon\Carbon;
use FireflyIII\Enums\AccountTypeEnum;
use FireflyIII\Events\Preferences\UserGroupChangedPrimaryCurrency;
use FireflyIII\Events\Test\UserTestsNotificationChannel;
use FireflyIII\Exceptions\FireflyException;
use FireflyIII\Http\Requests\PreferencesRequest;
use FireflyIII\Models\Account;
use FireflyIII\Models\Preference;
use FireflyIII\Repositories\Account\AccountRepositoryInterface;
use FireflyIII\Support\Facades\AppConfiguration;
use FireflyIII\Support\Facades\Navigation;
use FireflyIII\Support\Facades\Preferences;
use FireflyIII\Support\Facades\Steam;
use FireflyIII\Support\Singleton\PreferencesSingleton;
use FireflyIII\User;
use Illuminate\Contracts\View\Factory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;
use JsonException;
use Safe\Exceptions\FilesystemException;

use function Safe\file_get_contents;
use function Safe\json_decode;

/**
 * Class PreferencesController.
 */
final class PreferencesController extends Controller
{
    /**
     * PreferencesController constructor.
     */
    public function __construct()
    {
        parent::__construct();

        $this->middleware(static function ($request, $next) {
            app('view')->share('title', (string) trans('firefly.preferences'));
            app('view')->share('mainTitleIcon', 'bi-gear-wide-connected');

            return $next($request);
        });
    }

    /**
     * Show overview of preferences.
     *
     * @return Factory|View
     *
     * @throws FireflyException
     * @throws FilesystemException
     */
    public function index(AccountRepositoryInterface $repository): Factory|\Illuminate\Contracts\View\View
    {
        $isDocker              = config('firefly.is_docker');
        $viewRange             = Navigation::getViewRange(false);
        $language              = Steam::getLanguage();
        $languages             = config('firefly.languages');
        $locale                = Preferences::get('locale', config('firefly.default_locale', 'equal'))->data;
        $listPageSize          = Preferences::get('list_page_size', 50)->data;
        $darkMode              = Preferences::get('dark_mode', 'browser')->data;
        $customFiscalYear      = Preferences::get('custom_fiscal_year', 0)->data;
        $fiscalYearStartStr    = Preferences::get('fiscal_year_start', '01-01')->data;
        $convertToPrimary      = $this->convertToPrimary;
        if (is_array($fiscalYearStartStr)) {
            $fiscalYearStartStr = '01-01';
        }
        $fiscalYearStart       = sprintf('%s-%s', Carbon::now()->format('Y'), (string) $fiscalYearStartStr);
        $tjOptionalFields      = Preferences::get('transaction_journal_optional_fields', [])->data;

        // missing fields will give an error unless set, so:
        $tjOptionalFields['external_url'] ??= false;
        $tjOptionalFields['location']     ??= false;
        $tjOptionalFields['links']        ??= false;

        $availableDarkModes    = config('firefly.available_dark_modes');
        $anonymous             = Steam::anonymous();

        ksort($languages);

        // list of locales also has "equal" which makes it equal to whatever the language is.

        try {
            $locales = json_decode(file_get_contents(resource_path(sprintf('locales/%s/locales.json', $language))), true, 512, JSON_THROW_ON_ERROR);
        } catch (JsonException $e) {
            Log::error($e->getMessage());
            $locales = [];
        }
        $locales               = ['equal' => (string) trans('firefly.equal_to_language')] + $locales;

        $mapEnabled            = true === AppConfiguration::get('enable_external_map', config('firefly.enable_external_map', false))->data;

        return view('preferences.index', [
            'anonymous'          => $anonymous,
            'language'           => $language,
            'mapEnabled'         => $mapEnabled,
            'isDocker'           => $isDocker,
            'languages'          => $languages,
            'darkMode'           => $darkMode,
            'availableDarkModes' => $availableDarkModes,
            'convertToPrimary'   => $convertToPrimary,
            'locales'            => $locales,
            'locale'             => $locale,
            'tjOptionalFields'   => $tjOptionalFields,
            'viewRange'          => $viewRange,
            'customFiscalYear'   => $customFiscalYear,
            'listPageSize'       => $listPageSize,
            'fiscalYearStart'    => $fiscalYearStart,
        ]);
    }

    /**
     * Store new preferences.
     *
     * @throws FireflyException
     *
     * @SuppressWarnings("PHPMD.ExcessiveMethodLength")
     * @SuppressWarnings("PHPMD.NPathComplexity")
     */
    public function postIndex(PreferencesRequest $request): RedirectResponse
    {
        Log::debug('postIndex for preferences.');

        // view range:
        Log::debug(sprintf('Let viewRange to "%s"', $request->input('viewRange')));
        Preferences::set('view_range', $request->input('viewRange'));
        // forget session values:
        session()->forget('start');
        session()->forget('end');
        session()->forget('range');


        // convert primary
        $convertToPrimary  = 1 === (int) $request->input('convertToPrimary');
        if ($convertToPrimary && !$this->convertToPrimary) {
            // set to true!
            Log::debug('User sets convertToPrimary to true.');
            Preferences::set('convert_to_primary', true);
            $singleton = PreferencesSingleton::getInstance();
            $singleton->resetPreferences();
            event(new UserGroupChangedPrimaryCurrency(auth()->user()->userGroup));
        }
        Preferences::set('convert_to_primary', $convertToPrimary);

        // custom fiscal year
        $customFiscalYear  = 1 === (int) $request->input('customFiscalYear');
        Preferences::set('custom_fiscal_year', $customFiscalYear);
        $fiscalYearString  = (string) $request->input('fiscalYearStart');
        if ('' !== $fiscalYearString) {
            $fiscalYearStart = Carbon::parse($fiscalYearString, config('app.timezone'))->format('m-d');
            Preferences::set('fiscal_year_start', $fiscalYearStart);
        }

        // save page size:
        Preferences::set('list_page_size', 50);
        $listPageSize      = (int) $request->input('listPageSize');
        if ($listPageSize > 0 && $listPageSize < 1337) {
            Preferences::set('list_page_size', $listPageSize);
        }

        // language:
        /** @var Preference $currentLang */
        $currentLang       = Preferences::get('language', 'en_US');
        $lang              = $request->input('language');
        if (array_key_exists($lang, config('firefly.languages'))) {
            Preferences::set('language', $lang);
        }
        // this string is untranslated on purpose.
        if ($currentLang->data !== $lang) {
            session()->flash('info', 'All translations are supplied by volunteers. There might be errors and mistakes. I appreciate your feedback.');
        }

        // same for locale:
        if (!auth()->user()->hasRole('demo')) {
            $locale = (string) $request->input('locale');
            $locale = '' === $locale ? null : $locale;
            Preferences::set('locale', $locale);
        }

        // optional fields for transactions:
        $setOptions        = $request->input('tj') ?? [];
        $optionalTj        = [
            'interest_date'      => array_key_exists('interest_date', $setOptions),
            'book_date'          => array_key_exists('book_date', $setOptions),
            'process_date'       => array_key_exists('process_date', $setOptions),
            'due_date'           => array_key_exists('due_date', $setOptions),
            'payment_date'       => array_key_exists('payment_date', $setOptions),
            'invoice_date'       => array_key_exists('invoice_date', $setOptions),
            'internal_reference' => array_key_exists('internal_reference', $setOptions),
            'notes'              => array_key_exists('notes', $setOptions),
            'attachments'        => array_key_exists('attachments', $setOptions),
            'external_url'       => array_key_exists('external_url', $setOptions),
            'location'           => array_key_exists('location', $setOptions),
            'links'              => array_key_exists('links', $setOptions),
        ];
        Preferences::set('transaction_journal_optional_fields', $optionalTj);

        // dark mode
        $darkMode          = $request->input('darkMode') ?? 'browser';
        if (in_array($darkMode, config('firefly.available_dark_modes'), true)) {
            Preferences::set('dark_mode', $darkMode);
        }

        // anonymous amounts?
        $anonymous         = '1' === $request->input('anonymous');
        Preferences::set('anonymous', $anonymous);

        // save and continue
        session()->flash('success', (string) trans('firefly.saved_preferences'));
        Preferences::mark();
        Log::debug('Done saving settings.');

        return redirect(route('preferences.index'));
    }

    public function testNotification(Request $request): mixed
    {
        $all     = $request->only(['channel']);
        $channel = $all['channel'] ?? '';

        if (true === auth()->user()->hasRole('demo')) {
            session()->flash('error', (string) trans('firefly.not_available_demo_user'));

            return redirect(route('preferences.index'));
        }

        switch ($channel) {
            default:
                session()->flash('error', (string) trans('firefly.notification_test_failed', ['channel' => $channel]));

                break;

            case 'email':
            case 'slack':
            case 'pushover':
            case 'ntfy':
                /** @var User $user */
                $user = auth()->user();
                Log::debug(sprintf('Now in testNotification("%s") controller.', $channel));
                event(new UserTestsNotificationChannel($channel, $user));
                session()->flash('success', (string) trans('firefly.notification_test_executed', ['channel' => $channel]));
        }

        return '';
    }
}
