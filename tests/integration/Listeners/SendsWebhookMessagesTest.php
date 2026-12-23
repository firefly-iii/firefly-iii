<?php

/*
 * SendsWebhookMessagesTest.php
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
 * along with this program.  If not, see https://www.gnu.org/licenses/.
 */

declare(strict_types=1);

namespace Tests\integration\Listeners;

use FireflyIII\Events\Model\Webhook\WebhookMessagesRequestSending;
use FireflyIII\Jobs\SendWebhookMessage;
use FireflyIII\Listeners\Model\Webhook\SendsWebhookMessages;
use FireflyIII\Models\Webhook;
use FireflyIII\Models\WebhookMessage;
use FireflyIII\User;
use Illuminate\Support\Facades\Bus;
use Illuminate\Support\Facades\DB;
use Override;
use Tests\integration\TestCase;

/**
 * @internal
 *
 * @coversNothing
 */
final class SendsWebhookMessagesTest extends TestCase
{
    private ?User $user       = null;
    private ?Webhook $webhook = null;

    public function testSendsOnlyMessagesWithFewAttemptsAndAtMostFive(): void
    {
        $exhausted = [$this->message(sent: false, attempts: 3), $this->message(sent: false, attempts: 4)];
        $alreadySent = $this->message(sent: true, attempts: 1);
        $retry     = $this->message(sent: false, attempts: 2);
        $fresh     = [];
        for ($i = 0; $i < 6; ++$i) {
            $fresh[] = $this->message(sent: false, attempts: 0);
        }

        Bus::fake();
        $this->handle();

        // the 5 oldest messages with at most 2 attempts: the retry plus the first four fresh ones.
        $expected = array_merge([$retry], array_slice($fresh, 0, 4));
        Bus::assertDispatchedTimes(SendWebhookMessage::class, 5);
        foreach ($expected as $id) {
            self::assertTrue((bool) WebhookMessage::query()->find($id)->sent, sprintf('Message %d should have been sent.', $id));
        }
        foreach (array_merge($exhausted, [$fresh[4], $fresh[5]]) as $id) {
            self::assertFalse((bool) WebhookMessage::query()->find($id)->sent, sprintf('Message %d should not have been sent.', $id));
        }
        self::assertTrue((bool) WebhookMessage::query()->find($alreadySent)->sent);
    }

    /**
     * Messages that failed three times stay unsent. They must not cost a query each, every time a transaction is stored.
     */
    public function testQueryCountDoesNotGrowWithExhaustedMessages(): void
    {
        Bus::fake();
        // the first run reads some configuration, warm that up first.
        $this->message(sent: false, attempts: 0);
        $this->handle();

        $this->message(sent: false, attempts: 3);
        $this->message(sent: false, attempts: 0);
        $few = $this->countQueries();

        for ($i = 0; $i < 30; ++$i) {
            $this->message(sent: false, attempts: 3);
        }
        $this->message(sent: false, attempts: 0);
        $many = $this->countQueries();

        self::assertLessThanOrEqual($few, $many, "Querying the unsent messages should not depend on how many exhausted ones there are.");
    }

    #[Override]
    protected function setUp(): void
    {
        parent::setUp();
        config(['firefly.feature_flags.webhooks' => true, 'firefly.allow_webhooks' => true]);
        $this->user    = $this->createAuthenticatedUser();
        $this->webhook = Webhook::create([
            'user_id'       => $this->user->id,
            'user_group_id' => $this->user->user_group_id,
            'active'        => true,
            'title'         => 'Test',
            'trigger'       => 1,
            'response'      => 1,
            'delivery'      => 1,
            'secret'        => 'abcdefghijklmnopqrstuvwx',
            'url'           => 'https://example.com/hook',
        ]);
    }

    private function countQueries(): int
    {
        DB::enableQueryLog();
        DB::flushQueryLog();
        $this->handle();
        $count = count(DB::getQueryLog());
        DB::disableQueryLog();

        return $count;
    }

    private function handle(): void
    {
        new SendsWebhookMessages()->handle(new WebhookMessagesRequestSending());
    }

    private function message(bool $sent, int $attempts): int
    {
        $id = DB::table('webhook_messages')->insertGetId([
            'created_at' => now(),
            'updated_at' => now(),
            'sent'       => $sent,
            'errored'    => $attempts > 0,
            'webhook_id' => $this->webhook->id,
            'uuid'       => sprintf('uuid-%d-%d', random_int(1, 1_000_000), $attempts),
            'message'    => '{}',
        ]);
        for ($i = 0; $i < $attempts; ++$i) {
            DB::table('webhook_attempts')->insert([
                'created_at'         => now(),
                'updated_at'         => now(),
                'webhook_message_id' => $id,
                'status_code'        => 500,
            ]);
        }

        return $id;
    }
}
