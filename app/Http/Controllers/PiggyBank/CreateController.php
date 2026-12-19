<?php

/**
 * CreateController.php
 * Copyright (c) 2020 james@firefly-iii.org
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

namespace FireflyIII\Http\Controllers\PiggyBank;

use FireflyIII\Exceptions\FireflyException;
use FireflyIII\Helpers\Attachments\AttachmentHelperInterface;
use FireflyIII\Http\Controllers\Controller;
use FireflyIII\Http\Requests\PiggyBankStoreRequest;
use FireflyIII\Repositories\ObjectGroup\ObjectGroupRepositoryInterface;
use FireflyIII\Repositories\PiggyBank\PiggyBankRepositoryInterface;
use FireflyIII\Support\Facades\Preferences;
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
    private AttachmentHelperInterface $attachments;
    private PiggyBankRepositoryInterface $piggyRepos;
    private ObjectGroupRepositoryInterface $objectGroupRepository;

    /**
     * PiggyBankController constructor.
     */
    public function __construct()
    {
        parent::__construct();

        $this->middleware(function ($request, $next) {
            app('view')->share('title', (string) trans('firefly.piggyBanks'));
            app('view')->share('mainTitleIcon', 'bi-piggy-bank');

            $this->attachments           = app(AttachmentHelperInterface::class);
            $this->piggyRepos            = app(PiggyBankRepositoryInterface::class);
            $this->objectGroupRepository = app(ObjectGroupRepositoryInterface::class);

            return $next($request);
        });
    }

    /**
     * Create a piggy bank.
     *
     * @return Factory|View
     */
    public function create(Request $request): Factory|\Illuminate\Contracts\View\View
    {
        $subTitle                  = (string) trans('firefly.new_piggy_bank');
        $subTitleIcon              = 'bi-plus';
        $request->old('_token');
        $preFilled                 = $request->old() ?? [];
        if (!array_key_exists('transaction_currency_id', $preFilled)) {
            $preFilled['transaction_currency_id'] = $this->primaryCurrency->id;
        }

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
        session()->flash('preFilled', $preFilled);

        return view('piggy-banks.create', ['subTitle' => $subTitle, 'subTitleIcon' => $subTitleIcon, 'preFilled' => $preFilled, 'from' => $this->requestFrom]);
    }

    /**
     * Store a new piggy bank.
     *
     * @return RedirectResponse
     *
     * @throws FireflyException
     */
    public function store(PiggyBankStoreRequest $request)
    {
        $data      = $request->getPiggyBankData();

        if (null === $data['start_date']) {
            $data['start_date'] = today(config('app.timezone'));
        }
        $piggyBank = $this->piggyRepos->store($data);

        session()->flash('success', (string) trans('firefly.stored_piggy_bank', ['name' => $piggyBank->name]));
        session()->flash('success_url', route('piggy-banks.show', [$piggyBank->id]));
        Preferences::mark();

        // store attachment(s):
        /** @var null|array $files */
        $files     = $request->hasFile('attachments') ? $request->file('attachments') : null;
        if (null !== $files && !auth()->user()->hasRole('demo')) {
            $this->attachments->saveAttachmentsForModel($piggyBank, $files);
        }
        if (null !== $files && auth()->user()->hasRole('demo')) {
            Log::channel('audit')->warning(sprintf('The demo user is trying to upload attachments in %s.', __METHOD__));
            session()->flash('info', (string) trans('firefly.no_att_demo_user'));
        }

        if (count($this->attachments->getMessages()->get('attachments')) > 0) {
            $request->session()->flash('info', $this->attachments->getMessages()->get('attachments'));
        }

        if (1 === (int) $request->input('create_another')) {
            return redirect(route('piggy-banks.create'))->withInput();
        }

        return redirect(route('index').$this->postFrom);
    }
}
