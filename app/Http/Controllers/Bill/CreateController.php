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

namespace FireflyIII\Http\Controllers\Bill;

use FireflyIII\Exceptions\FireflyException;
use FireflyIII\Helpers\Attachments\AttachmentHelperInterface;
use FireflyIII\Http\Controllers\Controller;
use FireflyIII\Http\Requests\BillStoreRequest;
use FireflyIII\Repositories\Bill\BillRepositoryInterface;
use FireflyIII\Repositories\ObjectGroup\ObjectGroupRepositoryInterface;
use FireflyIII\Support\Facades\Preferences;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

/**
 * Class CreateController
 */
final class CreateController extends Controller
{
    private AttachmentHelperInterface $attachments;
    private BillRepositoryInterface $repository;
    private ObjectGroupRepositoryInterface $objectGroupRepository;

    /**
     * BillController constructor.
     */
    public function __construct()
    {
        parent::__construct();

        $this->middleware(function ($request, $next) {
            app('view')->share('title', (string) trans('firefly.bills'));
            app('view')->share('mainTitleIcon', 'bi-calendar');
            $this->attachments           = app(AttachmentHelperInterface::class);
            $this->repository            = app(BillRepositoryInterface::class);
            $this->objectGroupRepository = app(ObjectGroupRepositoryInterface::class);

            return $next($request);
        });
    }

    /**
     * Create a new bill.
     */
    public function create(Request $request): Factory|View
    {
        $objectGroupId   = (int) $request->query('object_group_id', 0);
        $objectGroupName = '';
        if (0 !== $objectGroupId) {
            $objectGroup = $this->objectGroupRepository->find($objectGroupId);
            if (null !== $objectGroup) {
                $objectGroupName = $objectGroup->title;
            }
        }
        $preFilled       = [
            'object_group' => $objectGroupName,
        ];
        $periods         = [];

        /** @var array $billPeriods */
        $billPeriods     = config('firefly.bill_periods');
        foreach ($billPeriods as $current) {
            $periods[$current] = (string) trans('firefly.repeat_freq_'.$current);
        }
        $subTitle        = (string) trans('firefly.create_new_bill');
        $request->session()->flash('preFilled', $preFilled);

        return view('bills.create', ['periods' => $periods, 'subTitle' => $subTitle, 'from' => $this->requestFrom, 'preFilled' => $preFilled]);
    }

    /**
     * Store a new bill.
     */
    public function store(BillStoreRequest $request): RedirectResponse
    {
        $billData           = $request->getBillData();
        $billData['active'] = true;

        try {
            $bill = $this->repository->store($billData);
        } catch (FireflyException $e) {
            Log::error($e->getMessage());
            $request->session()->flash('error', (string) trans('firefly.bill_store_error'));

            return redirect(route('bills.create'))->withInput();
        }

        Log::channel('audit')->info('Stored new bill.', $billData);
        $request->session()->flash('success', (string) trans('firefly.stored_new_bill', ['name' => $bill->name]));
        Preferences::mark();

        /** @var null|array $files */
        $files              = $request->hasFile('attachments') ? $request->file('attachments') : null;
        if (null !== $files && !auth()->user()->hasRole('demo')) {
            $this->attachments->saveAttachmentsForModel($bill, $files);
        }
        if (null !== $files && auth()->user()->hasRole('demo')) {
            Log::channel('audit')->warning(sprintf('The demo user is trying to upload attachments in %s.', __METHOD__));
            session()->flash('info', (string) trans('firefly.no_att_demo_user'));
        }

        if (count($this->attachments->getMessages()->get('attachments')) > 0) {
            $request->session()->flash('info', $this->attachments->getMessages()->get('attachments'));
        }

        if (1 === (int) $request->input('create_another')) {
            return redirect(route('bills.create'))->withInput();
        }

        return redirect(route('index').$this->postFrom);
    }
}
