/*
 * get.js
 * Copyright (c) 2023 james@firefly-iii.org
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

import { api } from "../../../boot/axios";

export default class Get {
    list(
        params,
    ) {
        return api.get(
            "/api/v1/webhooks",
            {
                params: params,
            },
        );
    }

    show(
        id,
        params,
    ) {
        return api.get(
            "/api/v1/webhooks/" +
                parseInt(
                    id,
                ),
            {
                params: params,
            },
        );
    }
    messages(
        id,
        params,
    ) {
        return api.get(
            "/api/v1/webhooks/" +
                parseInt(
                    id,
                ) +
                "/messages",
            {
                params: params,
            },
        );
    }
    message(
        webhook,
        message,
        params,
    ) {
        return api.get(
            "/api/v1/webhooks/" +
                parseInt(
                    webhook,
                ) +
                "/messages/" +
                parseInt(
                    message,
                ),
            {
                params: params,
            },
        );
    }
    attempts(
        webhook,
        message,
        params,
    ) {
        return api.get(
            "/api/v1/webhooks/" +
                parseInt(
                    webhook,
                ) +
                "/messages/" +
                parseInt(
                    message,
                ) +
                "/attempts",
            {
                params: params,
            },
        );
    }
}
