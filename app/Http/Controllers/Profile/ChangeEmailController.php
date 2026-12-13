<?php

/*
 * ChangeEmailController.php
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
 * along with this program.  If not, see <https://www.gnu.org/licenses/>.
 */

declare(strict_types=1);

namespace FireflyIII\Http\Controllers\Profile;

use FireflyIII\Events\Security\User\UserChangedEmailAddress;
use FireflyIII\Exceptions\FireflyException;
use FireflyIII\Exceptions\ValidationException;
use FireflyIII\Http\Controllers\Controller;
use FireflyIII\Http\Middleware\IsDemoUser;
use FireflyIII\Http\Requests\EmailFormRequest;
use FireflyIII\Models\Preference;
use FireflyIII\Repositories\User\UserRepositoryInterface;
use FireflyIII\Support\Facades\Preferences;
use FireflyIII\Support\Http\Controllers\CreateStuff;
use FireflyIII\User;
use Illuminate\Contracts\Validation\Factory as ValidationFactory;
use Illuminate\Contracts\View\Factory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Redirector;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;
use SensitiveParameter;

final class ChangeEmailController extends Controller
{
    use CreateStuff;

    protected bool $internalAuth;

    /**
     * ProfileController constructor.
     */
    public function __construct(
        protected ValidationFactory $validation,
    ) {
        parent::__construct();

        $this->middleware(static function ($request, $next) {
            app('view')->share('title', (string) trans('firefly.profile'));
            app('view')->share('mainTitleIcon', 'bi-person');

            return $next($request);
        });
        $authGuard          = config('firefly.authentication_guard');
        $this->internalAuth = 'web' === $authGuard;
        Log::debug(sprintf('ChangeEmailController::__construct(). Authentication guard is "%s"', $authGuard));

        $this->middleware(IsDemoUser::class)->except(['index']);
    }

    /**
     * Change your email address.
     */
    public function changeEmail(Request $request): Factory|RedirectResponse|View
    {
        if (!$this->internalAuth) {
            $request->session()->flash('error', trans('firefly.external_user_mgt_disabled'));

            return redirect(route('profile.index'));
        }

        $title        = auth()->user()->email;
        $email        = auth()->user()->email;
        $subTitle     = (string) trans('firefly.change_your_email');
        $subTitleIcon = 'bi-envelope';

        return view('profile.change-email', ['title' => $title, 'subTitle' => $subTitle, 'subTitleIcon' => $subTitleIcon, 'email' => $email]);
    }

    /**
     * Screen to confirm email change.
     *
     * @throws FireflyException
     */
    public function confirmEmailChange(#[SensitiveParameter] string $token): View
    {
        if (!$this->internalAuth) {
            throw new FireflyException(trans('firefly.external_user_mgt_disabled'));
        }

        // find preference with this token value.
        /** @var Collection $set */
        $set       = Preferences::findByName('email_change_confirm_token');

        /** @var null|User $user */
        $user      = null;

        /** @var Preference $preference */
        foreach ($set as $preference) {
            if (hash_equals($preference->data, $token)) {
                $user = $preference->user;
            }
        }
        // update user to clear blocked and blocked_code.
        if (null === $user) {
            throw new FireflyException('[a] Invalid token.');
        }
        if ('email_changed' !== $user->blocked_code) {
            throw new FireflyException('[b] Invalid token.');
        }
        $pageTitle = (string) trans('firefly.change_your_email');

        return view('auth.email.confirm-email-change', [
            'token'     => $token,
            'pageTitle' => $pageTitle,
        ]);
    }

    /**
     * Submit the change email form.
     */
    public function postChangeEmail(EmailFormRequest $request, UserRepositoryInterface $repository): Factory|Redirector|RedirectResponse
    {
        if (!$this->internalAuth) {
            $request->session()->flash('error', trans('firefly.external_user_mgt_disabled'));

            return redirect(route('profile.index'));
        }

        /** @var User $user */
        $user     = auth()->user();
        $newEmail = $request->convertString('email');
        $oldEmail = $user->email;
        if ($newEmail === $user->email) {
            session()->flash('error', (string) trans('firefly.email_not_changed'));

            return redirect(route('profile.change-email'))->withInput();
        }

        // validate user password before continuing:
        // the request has already validated both new passwords must be equal.
        $current  = (string) $request->post('password');

        /** @var User $user */
        $user     = auth()->user();

        try {
            $this->validateCurrentPassword($user, $current);
        } catch (ValidationException $e) {
            session()->flash('error', $e->getMessage());

            return redirect(route('profile.change-email'))->withInput();
        }

        $existing = $repository->findByEmail($newEmail);
        if ($existing instanceof User) {
            // force user logout.
            Auth::guard()->logout();
            $request->session()->invalidate();

            session()->flash('success', (string) trans('firefly.email_changed'));

            return redirect(route('index'));
        }

        // now actually update user:
        $repository->changeEmail($user, $newEmail);

        event(new UserChangedEmailAddress($user, $newEmail, $oldEmail));

        // force user logout.
        Auth::guard()->logout();
        $request->session()->invalidate();
        session()->flash('success', (string) trans('firefly.email_changed'));

        return redirect(route('index'));
    }

    public function postConfirmEmailChange(Request $request, UserRepositoryInterface $repository): RedirectResponse
    {
        if (!$this->internalAuth) {
            throw new FireflyException(trans('firefly.external_user_mgt_disabled'));
        }
        $token = (string) $request->post('token');

        // find preference with this token value.
        /** @var Collection $set */
        $set   = Preferences::findByName('email_change_confirm_token');

        /** @var null|User $user */
        $user  = null;

        /** @var Preference $preference */
        foreach ($set as $preference) {
            if (hash_equals($preference->data, $token)) {
                $user = $preference->user;
            }
        }
        // update user to clear blocked and blocked_code.
        if (null === $user) {
            throw new FireflyException('[a] Invalid token.');
        }
        if ('email_changed' !== $user->blocked_code) {
            throw new FireflyException('[b] Invalid token.');
        }

        try {
            $this->validateCurrentPassword($user, (string) $request->post('password'));
        } catch (ValidationException $e) {
            session()->flash('error', $e->getMessage());

            return redirect(route('profile.confirm-email-change', [$token]))->withInput();
        }
        // OK so user name matches, now do the rest.

        $repository->unblockUser($user);
        // also remove the "remote_guard_alt_email" preference.
        Preferences::deleteForUser($user, 'remote_guard_alt_email', true);
        // remove undo token.
        Preferences::deleteForUser($user, 'email_change_undo_token', true);

        // return to log in.
        session()->flash('success', (string) trans('firefly.login_with_new_email'));

        return redirect(route('login'));
    }

    /**
     * Validate users new password.
     *
     * @throws ValidationException
     */
    private function validateCurrentPassword(User $user, string $current): bool
    {
        if (!Hash::check($current, $user->password)) {
            throw new ValidationException((string) trans('firefly.invalid_current_password'));
        }

        return true;
    }
}
