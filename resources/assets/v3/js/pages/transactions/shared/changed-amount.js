/*
 * changed-amount.js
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

export function changedAmount(
    e,
) {
    if (
        null !==
        e
    ) {
        let index =
            parseInt(
                e
                    .target
                    .dataset
                    .index,
            );
        let value =
            e
                .target
                .value;
        if (
            "-" ===
            value.charAt(
                0,
            )
        ) {
            value =
                value.substring(
                    1,
                );
        }
        // switch commas for dots.
        let len =
            (
                value.match(
                    /,/g,
                ) ||
                []
            )
                .length;
        if (
            1 ===
            len
        ) {
            value =
                value.replace(
                    ",",
                    ".",
                );
        }
        this.entries[
            index
        ].amount =
            value;
    }

    this.groupProperties.totalAmount = 0;
    for (let i in this
        .entries) {
        if (
            Object.hasOwn(
                this
                    .entries,
                i,
            )
        ) {
            if (
                "" !==
                this
                    .entries[
                    i
                ]
                    .amount
            ) {
                this.groupProperties.totalAmount =
                    this
                        .groupProperties
                        .totalAmount +
                    parseFloat(
                        this
                            .entries[
                            i
                        ]
                            .amount,
                    );
            }
            // console.log("totalAmount is now", this.groupProperties.totalAmount);
        }
    }
}
