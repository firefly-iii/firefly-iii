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

namespace FireflyIII\Http\Controllers\Category;

use FireflyIII\Exceptions\FireflyException;
use FireflyIII\Helpers\Attachments\AttachmentHelperInterface;
use FireflyIII\Http\Controllers\Controller;
use FireflyIII\Http\Requests\CategoryFormRequest;
use FireflyIII\Repositories\Category\CategoryRepositoryInterface;
use FireflyIII\Repositories\ObjectGroup\ObjectGroupRepositoryInterface;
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
    private CategoryRepositoryInterface $repository;
    private ObjectGroupRepositoryInterface $objectGroupRepository;

    /**
     * CategoryController constructor.
     */
    public function __construct()
    {
        parent::__construct();

        $this->middleware(function ($request, $next) {
            app('view')->share('title', (string) trans('firefly.categories'));
            app('view')->share('mainTitleIcon', 'bi-bookmark');
            $this->repository            = app(CategoryRepositoryInterface::class);
            $this->attachments           = app(AttachmentHelperInterface::class);
            $this->objectGroupRepository = app(ObjectGroupRepositoryInterface::class);

            return $next($request);
        });
    }

    /**
     * Create category.
     *
     * @return Factory|View
     */
    public function create(Request $request): Factory|\Illuminate\Contracts\View\View
    {
        $subTitle                  = (string) trans('firefly.create_new_category');
        $preFilled                 = $request->old() ?? [];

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

        return view('categories.create', ['subTitle' => $subTitle, 'from' => $this->requestFrom, 'preFilled' => $preFilled]);
    }

    /**
     * Store new category.
     *
     * @return RedirectResponse
     *
     * @throws FireflyException
     */
    public function store(CategoryFormRequest $request)
    {
        $data     = $request->getCategoryData();
        $category = $this->repository->store($data);

        $request->session()->flash('success', (string) trans('firefly.stored_category', ['name' => $category->name]));
        Preferences::mark();

        // store attachment(s):
        /** @var null|array $files */
        $files    = $request->hasFile('attachments') ? $request->file('attachments') : null;
        if (null !== $files && !auth()->user()->hasRole('demo')) {
            $this->attachments->saveAttachmentsForModel($category, $files);
        }
        if (null !== $files && auth()->user()->hasRole('demo')) {
            Log::channel('audit')->warning(sprintf('The demo user is trying to upload attachments in %s.', __METHOD__));
            session()->flash('info', (string) trans('firefly.no_att_demo_user'));
        }

        if (count($this->attachments->getMessages()->get('attachments')) > 0) {
            $request->session()->flash('info', $this->attachments->getMessages()->get('attachments'));
        }

        if (1 === (int) $request->input('create_another')) {
            return redirect(route('categories.create'))->withInput();
        }

        return redirect(route('categories.index'));
    }
}
