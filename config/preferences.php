<?php

declare(strict_types=1);

use FireflyIII\Rules\Admin\IsValidSlackOrDiscordUrl;

return [
    'slack_webhook_url' => [
        'rules' => ['nullable', 'max:255', new IsValidSlackOrDiscordUrl()],
    ],
];
