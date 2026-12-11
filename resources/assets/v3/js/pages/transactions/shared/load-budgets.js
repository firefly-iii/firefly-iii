/*
 * load-budgets.js
 * Copyright (c) 2024 james@firefly-iii.org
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

import Get from "../../../api/model/budget/get.js";
import i18next from "i18next";

export function loadBudgets(
    includeInactive,
) {
    let params =
        {
            page: 1,
            limit: 1337,
        };
    let getter =
        new Get();
    return getter
        .list(
            params,
        )
        .then(
            (
                response,
            ) => {
                let returnData =
                    [
                        {
                            id: 0,
                            name: "(no budget)",
                        },
                    ];

                for (let i in response
                    .data
                    .data) {
                    if (
                        Object.hasOwn(
                            response
                                .data
                                .data,
                            i,
                        )
                    ) {
                        let current =
                            response
                                .data
                                .data[
                                i
                            ];
                        if (
                            true ===
                            current
                                .attributes
                                .active
                        ) {
                            let obj =
                                {
                                    id: current.id,
                                    name: current
                                        .attributes
                                        .name,
                                    active: current
                                        .attributes
                                        .active,
                                };
                            returnData.push(
                                obj,
                            );
                            continue;
                        }
                        if (
                            includeInactive &&
                            false ===
                                current
                                    .attributes
                                    .active
                        ) {
                            let obj =
                                {
                                    id: current.id,
                                    name:
                                        current
                                            .attributes
                                            .name +
                                        " (" +
                                        i18next
                                            .t(
                                                "firefly.inactive",
                                            )
                                            .toLowerCase() +
                                        ")",
                                    active: current
                                        .attributes
                                        .active,
                                };
                            returnData.push(
                                obj,
                            );
                        }
                    }
                }
                return returnData;
            },
        );
}
