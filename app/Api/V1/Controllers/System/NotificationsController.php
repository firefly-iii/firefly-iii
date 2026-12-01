<?php

declare(strict_types=1);

namespace FireflyIII\Api\V1\Controllers\System;

use FireflyIII\Api\V1\Controllers\Controller;
use FireflyIII\Events\Test\UserTestsNotificationChannel;
use FireflyIII\User;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Log;

final class NotificationsController extends Controller
{
    public function testNotification(string $channel): JsonResponse
    {
        if (true === auth()->user()->hasRole('demo')) {
            throw new AuthorizationException();
        }

        switch ($channel) {
            default:
                session()->flash('error', (string) trans('firefly.notification_test_failed', ['channel' => $channel]));

                break;

            case 'email':
            case 'slack':
            case 'pushover':
                /** @var User $user */
                $user = auth()->user();
                Log::debug(sprintf('Now in testNotification("%s") controller.', $channel));
                event(new UserTestsNotificationChannel($channel, $user));
        }

        return response()->json([], 204);
    }
}
