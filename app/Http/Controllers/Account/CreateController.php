<?php

/**
 * CreateController.php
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

namespace FireflyIII\Http\Controllers\Account;

use FireflyIII\Enums\AccountTypeEnum;
use FireflyIII\Helpers\Attachments\AttachmentHelperInterface;
use FireflyIII\Http\Controllers\Controller;
use FireflyIII\Http\Requests\AccountFormRequest;
use FireflyIII\Repositories\Account\AccountRepositoryInterface;
use FireflyIII\Repositories\ObjectGroup\ObjectGroupRepositoryInterface;
use FireflyIII\Support\Facades\Preferences;
use FireflyIII\Support\Http\Controllers\ModelInformation;
use Illuminate\Contracts\View\Factory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;

/**
 * Class CreateController
 */
final class CreateController extends Controller
{
    use ModelInformation;

    private AttachmentHelperInterface $attachments;
    private AccountRepositoryInterface $repository;
    private ObjectGroupRepositoryInterface $objectGroupRepository;

    /**
     * CreateController constructor.
     */
    public function __construct()
    {
        parent::__construct();

        // translations:
        $this->middleware(function ($request, $next) {
            app('view')->share('mainTitleIcon', 'bi-credit-card');
            app('view')->share('title', (string) trans('firefly.accounts'));

            $this->repository            = app(AccountRepositoryInterface::class);
            $this->attachments           = app(AttachmentHelperInterface::class);
            $this->objectGroupRepository = app(ObjectGroupRepositoryInterface::class);

            return $next($request);
        });
    }

    /**
     * Create a new account.
     *
     * @return Factory|View
     */
    public function create(Request $request, string $objectType): Factory|\Illuminate\Contracts\View\View
    {
        $subTitleIcon              = config(sprintf('firefly.subIconsByIdentifier.%s', $objectType));
        $subTitle                  = (string) trans(sprintf('firefly.make_new_%s_account', $objectType));
        $roles                     = $this->getRoles();
        $liabilityTypes            = $this->getLiabilityTypes();
        $hasOldInput               = null !== $request->old('_token');
        $locations                 = [
            'location' => [
                'latitude'     => $hasOldInput ? old('location_latitude') : config('firefly.default_location.latitude'),
                'longitude'    => $hasOldInput ? old('location_longitude') : config('firefly.default_location.longitude'),
                'zoom_level'   => $hasOldInput ? old('location_zoom_level') : config('firefly.default_location.zoom_level'),
                'has_location' => $hasOldInput && 'true' === old('location_has_location'),
            ],
        ];
        $liabilityDirections       = ['debit' => trans('firefly.liability_direction_debit'), 'credit' => trans('firefly.liability_direction_credit')];

        // interest calculation periods:
        $interestPeriods           = [];
        foreach (config('firefly.interest_periods') as $period) {
            $interestPeriods[$period] = trans(sprintf('firefly.interest_calc_%s', $period));
        }

        $preFilled                 = [
            'currency_id'          => $this->primaryCurrency->id,
            'include_net_worth'    => !$hasOldInput || (bool) $request->old('include_net_worth'),
            'is_payment_processor' => (bool) $request->old('is_payment_processor'),
        ];

        // find object group
        $objectGroupId             = (int) $request->query('object_group_id', 0);
        $objectGroupName           = '';
        if (0 !== $objectGroupId) {
            $objectGroup = $this->objectGroupRepository->find($objectGroupId);
            if (null !== $objectGroup) {
                $objectGroupName = $objectGroup->title;
            }
        }
        $preFilled['object_group'] = $objectGroupName;

        // prefill some data
        $request->session()->flash('preFilled', $preFilled);
        // issue #8321
        $showNetWorth              = true;
        if ('liabilities' !== $objectType && 'asset' !== $objectType) {
            $showNetWorth = false;
        }

        Log::channel('audit')->info('Creating new account.');

        return view('accounts.create', [
            'subTitleIcon'        => $subTitleIcon,
            'from'                => $this->requestFrom,
            'liabilityDirections' => $liabilityDirections,
            'showNetWorth'        => $showNetWorth,
            'locations'           => $locations,
            'objectType'          => $objectType,
            'interestPeriods'     => $interestPeriods,
            'subTitle'            => $subTitle,
            'roles'               => $roles,
            'liabilityTypes'      => $liabilityTypes,
        ]);
    }

    public function store(AccountFormRequest $request): RedirectResponse
    {
        $data      = $request->getAccountData();
        $account   = $this->repository->store($data);
        $request->session()->flash('success', (string) trans('firefly.stored_new_account', ['name' => $account->name]));
        Preferences::mark();

        Log::channel('audit')->info('Stored new account.', $data);

        // update preferences if necessary:
        $frontpage = Preferences::get('frontpage_accounts', [])->data;
        if (!is_array($frontpage)) {
            $frontpage = [];
        }
        if (AccountTypeEnum::ASSET->value === $account->accountType->type) {
            $frontpage[] = $account->id;
            Preferences::set('frontpage_accounts', $frontpage);
        }

        // store attachment(s):
        /** @var null|array $files */
        $files     = $request->hasFile('attachments') ? $request->file('attachments') : null;
        if (null !== $files && !auth()->user()->hasRole('demo')) {
            $this->attachments->saveAttachmentsForModel($account, $files);
        }
        if (null !== $files && auth()->user()->hasRole('demo')) {
            Log::channel('audit')->warning(sprintf('The demo user is trying to upload attachments in %s.', __METHOD__));
            session()->flash('info', (string) trans('firefly.no_att_demo_user'));
        }

        if (count($this->attachments->getMessages()->get('attachments')) > 0) {
            $request->session()->flash('info', $this->attachments->getMessages()->get('attachments'));
        }

        if (1 === (int) $request->input('create_another')) {
            return redirect(route('accounts.create', [$request->input('objectType')]).'?_from='.$this->requestFrom)->withInput();
        }

        // multi-tab redirect
        return redirect(route('index').$this->postFrom);
    }
}
