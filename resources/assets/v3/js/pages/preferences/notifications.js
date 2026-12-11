/*
 * dashboard.js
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

import "../../boot/bootstrap.js";
import sidebar from "../shared/sidebar.js";
import dates from "../shared/dates.js";
import Alpine from "@alpinejs/csp";
import Get from "../../api/configuration/get.js";
import Post from "../../api/preferences/post.js";
import i18next from "i18next";
import { getFreshVariables } from "../../store/get-fresh-variables.js";

import Notifications from "../../api/system/notifications.js";
window.enableDates = false;

let index =
    function () {
        return {
            i18next:
                null,
            loadingChannels: true,
            loadingNotifications: true,

            loading_slack_webhook_url: true,
            slack_webhook_url:
                "",

            loading_pushover_app_token: true,
            pushover_app_token:
                "",

            loading_pushover_user_token: true,
            pushover_user_token:
                "",

            channels:
                {},
            notifications:
                [],
            error_message:
                "",
            success_message:
                "",

            init() {
                this.i18next =
                    i18next;
                this.loadChannels();
                this.loadNotifications();
                this.loadPreferences();
                // console.log('Watch notifications', value);
                // });
                this.$watch(
                    "slack_webhook_url",
                    (
                        value,
                    ) => {
                        document
                            .querySelector(
                                'input[name="slack_webhook_url"]',
                            )
                            .classList.remove(
                                "validation",
                                "is-invalid",
                            );
                        // remove validation is-invalid
                        new Post()
                            .post(
                                "slack_webhook_url",
                                value,
                            )
                            .then(
                                () => {
                                    this.loadChannels();
                                },
                            )
                            .catch(
                                () => {
                                    // add validation is-invalid
                                    document
                                        .querySelector(
                                            'input[name="slack_webhook_url"]',
                                        )
                                        .classList.add(
                                            "validation",
                                            "is-invalid",
                                        );
                                },
                            );
                        this.showIcon(
                            "slack_webhook_url",
                        );
                    },
                );
                this.$watch(
                    "pushover_app_token",
                    (
                        value,
                    ) => {
                        new Post().post(
                            "pushover_app_token",
                            value,
                        );
                        this.showIcon(
                            "pushover_app_token",
                        );
                        this.loadChannels();
                    },
                );
                this.$watch(
                    "pushover_user_token",
                    (
                        value,
                    ) => {
                        new Post().post(
                            "pushover_user_token",
                            value,
                        );
                        this.showIcon(
                            "pushover_user_token",
                        );
                        this.loadChannels();
                    },
                );
            },
            loadPreferences() {
                getFreshVariables(
                    [
                        "slack_webhook_url",
                        "pushover_app_token",
                        "pushover_user_token",
                    ],
                ).then(
                    (
                        values,
                    ) => {
                        for (let key in values) {
                            if (
                                Object.hasOwn(
                                    values,
                                    key,
                                )
                            ) {
                                this[
                                    key
                                ] =
                                    values[
                                        key
                                    ];
                                this[
                                    `loading_${key}`
                                ] =
                                    false;
                            }
                        }
                    },
                );
            },
            loadNotifications() {
                new Get()
                    .getByName(
                        "notifications.notifications.user",
                    )
                    .then(
                        (
                            response,
                        ) => {
                            let objects =
                                response
                                    .data
                                    .data
                                    .value;
                            for (let key in objects) {
                                if (
                                    Object.hasOwn(
                                        objects,
                                        key,
                                    )
                                ) {
                                    this.notifications.push(
                                        {
                                            key: key,
                                            enabled:
                                                true ===
                                                objects[
                                                    key
                                                ]
                                                    .enabled,
                                            configurable:
                                                true ===
                                                objects[
                                                    key
                                                ]
                                                    .configurable,
                                        },
                                    );
                                }
                            }
                        },
                    )
                    .then(
                        () => {
                            let keys =
                                [];
                            this.notifications.forEach(
                                (
                                    notification,
                                ) => {
                                    const key =
                                        "notification_" +
                                        notification.key;
                                    keys.push(
                                        key,
                                    );
                                },
                            );
                            // get preferences for all notifications, and set enabled to true or false.
                            getFreshVariables(
                                keys,
                            ).then(
                                (
                                    values,
                                ) => {
                                    this.notifications.forEach(
                                        (
                                            notification,
                                        ) => {
                                            const key =
                                                "notification_" +
                                                notification.key;
                                            notification.enabled =
                                                true ===
                                                values[
                                                    key
                                                ];
                                        },
                                    );
                                    this.loadingNotifications = false;
                                    this.$watch(
                                        "notifications",
                                        (
                                            newValue,
                                            oldValue,
                                        ) => {
                                            for (
                                                let i = 0;
                                                i <
                                                newValue.length;
                                                i++
                                            ) {
                                                if (
                                                    newValue[
                                                        i
                                                    ]
                                                        .enabled !==
                                                    oldValue[
                                                        i
                                                    ]
                                                        .enabled
                                                ) {
                                                    // show "saved" message, then fade out:
                                                    const key =
                                                        "notification_" +
                                                        newValue[
                                                            i
                                                        ]
                                                            .key;
                                                    new Post().post(
                                                        key,
                                                        newValue[
                                                            i
                                                        ]
                                                            .enabled,
                                                    );
                                                    this.showIcon(
                                                        newValue[
                                                            i
                                                        ]
                                                            .key,
                                                    );
                                                }
                                            }
                                        },
                                    );
                                },
                            );
                        },
                    );
            },
            showIcon(
                key,
            ) {
                document
                    .querySelector(
                        'span.is-saved[data-item="' +
                            key +
                            '"]',
                    )
                    .classList.remove(
                        "invisible",
                    );
                setTimeout(
                    () => {
                        document
                            .querySelector(
                                'span.is-saved[data-item="' +
                                    key +
                                    '"]',
                            )
                            .classList.add(
                                "fade-out-hidden",
                                "invisible",
                            );
                    },
                    500,
                );
                setTimeout(
                    () => {
                        document
                            .querySelector(
                                'span.is-saved[data-item="' +
                                    key +
                                    '"]',
                            )
                            .classList.remove(
                                "fade-out-hidden",
                            );
                    },
                    1500,
                );
            },
            loadChannels() {
                this.loadingChannels = true;
                new Get()
                    .getByName(
                        "notifications.channels",
                    )
                    .then(
                        (
                            response,
                        ) => {
                            this.channels =
                                response.data.data.value;
                        },
                    )
                    .then(
                        () => {
                            this.getPreferences();
                        },
                    );
            },
            getPreferences() {
                // secretly we know the available channels are email, slack and pushover, and we can grab the preferences for them.
                const prefs =
                    [
                        "pushover_app_token",
                        "pushover_user_token",
                        "slack_webhook_url",
                    ];
                getFreshVariables(
                    prefs,
                ).then(
                    (
                        values,
                    ) => {
                        this.channels.pushover.app_token =
                            values.pushover_app_token;
                        this.channels.pushover.user_token =
                            values.pushover_user_token;
                        this.channels.pushover.enabled =
                            null !==
                                this
                                    .channels
                                    .pushover
                                    .app_token &&
                            "" !==
                                this
                                    .channels
                                    .pushover
                                    .app_token &&
                            null !==
                                this
                                    .channels
                                    .pushover
                                    .user_token &&
                            "" !==
                                this
                                    .channels
                                    .pushover
                                    .user_token;
                        this.channels.slack.webhook_url =
                            values.slack_webhook_url;
                        this.channels.slack.enabled =
                            null !==
                                this
                                    .channels
                                    .slack
                                    .webhook_url &&
                            "" !==
                                this
                                    .channels
                                    .slack
                                    .webhook_url;
                        this.loadingChannels = false;
                        //console.log("Channels", this.channels);
                    },
                );
            },
            testChannel(
                e,
            ) {
                this.success_message =
                    "";
                this.error_message =
                    "";
                const channel =
                    e
                        .currentTarget
                        .dataset
                        .channel;
                const target =
                    e.currentTarget;
                target.disabled = true;
                new Notifications()
                    .testNotification(
                        channel,
                    )
                    .then(
                        () => {
                            this.success_message =
                                i18next.t(
                                    "firefly.notification_test_executed_js",
                                    {
                                        channel:
                                            channel,
                                    },
                                );
                            target.disabled = false;
                        },
                    )
                    .catch(
                        () => {
                            this.error_message =
                                i18next.t(
                                    "firefly.notification_test_failed_js",
                                    {
                                        channel:
                                            channel,
                                    },
                                );
                            target.disabled = false;
                        },
                    );
            },
        };
    };

const comps =
    {
        index,
        sidebar,
        dates,
    };

function loadPage(
    comps,
) {
    // console.log('loadPage');
    Object.keys(
        comps,
    ).forEach(
        (
            comp,
        ) => {
            let data =
                comps[
                    comp
                ]();
            Alpine.data(
                comp,
                () =>
                    data,
            );
            // console.log(comp);
        },
    );
    Alpine.start();
}

// wait for load until bootstrapped event is received.
document.addEventListener(
    "firefly-iii-bootstrapped",
    () => {
        // console.log('Loaded through event listener.');
        loadPage(
            comps,
        );
    },
);
// or is bootstrapped before event is triggered.
if (
    window.bootstrapped
) {
    // console.log('Loaded through window variable.');
    loadPage(
        comps,
    );
}
