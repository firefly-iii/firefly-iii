/*
 * parse-from-entries.js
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

import formatDate from "../../../util/format-date.js";

/**
 *
 */
export function parseFromEntries(
    entries,
    originals,
    transactionType,
) {
    let returnArray =
        [];
    for (let i in entries) {
        if (
            Object.hasOwn(
                entries,
                i,
            )
        ) {
            const entry =
                entries[
                    i
                ];
            let compare = false;
            let original =
                {};
            if (
                originals !==
                    null &&
                Object.hasOwn(
                    originals,
                    i,
                )
            ) {
                compare = true;
                // let original = originals[i];
            }
            let current =
                {};

            // fields for transaction
            if (
                (compare &&
                    original.description !==
                        entry.description) ||
                !compare
            ) {
                current.description =
                    entry.description;
            }

            // original transaction journal id.
            if (
                Object.hasOwn(
                    entry,
                    "transaction_journal_id",
                ) &&
                parseInt(
                    entry.transaction_journal_id,
                ) >
                    0
            ) {
                current.transaction_journal_id =
                    parseInt(
                        entry.transaction_journal_id,
                    );
            }

            // source and destination NAME
            current.source_name =
                entry.source_account.name;
            current.destination_name =
                entry.destination_account.name;

            // amount information:
            current.amount =
                entry.amount;
            current.currency_code =
                entry.currency_code;
            if (
                true ===
                    entry.ogReconciled &&
                false ===
                    entry.reconciled
            ) {
                current.reconciled = false;
            }
            if (
                true ===
                entry.reconciled
            ) {
                current.reconciled = true;
            }

            // dates
            current.date =
                formatDate(
                    new Date(
                        entry.date,
                    ),
                    "yyyy-MM-dd'T'HH:mm:ssxxx",
                );
            // console.log('Full date thing', current.date);
            if (
                i >
                    0 &&
                !!returnArray[0]
            ) {
                // console.log("Overrule date for entry ", i, " with ", returnArray[0].date);
                current.date =
                    returnArray[0].date;
            }

            current.interest_date =
                entry.interest_date;
            current.book_date =
                entry.book_date;
            current.process_date =
                entry.process_date;
            current.due_date =
                entry.due_date;
            current.payment_date =
                entry.payment_date;
            current.invoice_date =
                entry.invoice_date;

            // meta
            current.budget_id =
                entry.budget_id;
            current.category_name =
                entry.category_name;
            const piggyId =
                parseInt(
                    entry.piggy_bank_id,
                );
            if (
                piggyId >
                0
            ) {
                current.piggy_bank_id =
                    piggyId;
            }

            current.bill_id =
                entry.bill_id;
            current.tags =
                entry.tags;
            current.notes =
                entry.notes;

            // more meta
            current.internal_reference =
                entry.internal_reference;
            current.external_url =
                entry.external_url;

            // location
            current.longitude =
                null;
            current.latitude =
                null;
            current.zoom_level =
                null;
            if (
                entry.hasLocation
            ) {
                current.longitude =
                    entry.longitude.toString();
                current.latitude =
                    entry.latitude.toString();
                current.zoom_level =
                    entry.zoom_level;
            }
            if (
                "__NO_CODE__" ===
                entry.foreign_currency_code
            ) {
                entry.foreign_currency_code =
                    "";
            }
            // if foreign amount currency code is set:
            current.foreign_amount =
                null;
            current.foreign_currency_code =
                null;
            if (
                typeof entry.foreign_currency_code !==
                    "undefined" &&
                "" !==
                    entry.foreign_currency_code.toString()
            ) {
                current.foreign_currency_code =
                    entry.foreign_currency_code;
                // console.log(
                //     "There is a foreign currency code set, ",
                //     current.foreign_currency_code,
                // );
                if (
                    typeof entry.foreign_amount !==
                        "undefined" &&
                    "" !==
                        entry.foreign_amount.toString() &&
                    0.0 !==
                        entry.foreign_amount
                ) {
                    current.foreign_amount =
                        entry.foreign_amount;
                    // console.log(
                    //     "There is also a foreign amount set, ",
                    //     current.foreign_amount,
                    // );
                }
            }
            if (
                null ===
                    current.foreign_amount ||
                null ===
                    current.foreign_currency_code
            ) {
                current.foreign_amount =
                    "0";
                current.foreign_currency_code =
                    "";
            }

            // if ID is set:
            if (
                typeof entry
                    .source_account
                    .id !==
                    "undefined" &&
                "" !==
                    entry.source_account.id.toString()
            ) {
                current.source_id =
                    entry.source_account.id;
            }
            if (
                typeof entry
                    .destination_account
                    .id !==
                    "undefined" &&
                "" !==
                    entry.destination_account.id.toString()
            ) {
                current.destination_id =
                    entry.destination_account.id;
            }
            if (
                i >
                0
            ) {
                if (
                    "withdrawal" ===
                    transactionType
                ) {
                    // overrule source
                    current.source_id =
                        returnArray[0].source_id;
                    current.source_name =
                        returnArray[0].source_name;
                }
                if (
                    "deposit" ===
                    transactionType
                ) {
                    // overrule destination
                    current.destination_id =
                        returnArray[0].destination_id;
                    current.destination_name =
                        returnArray[0].destination_name;
                }
                if (
                    "transfer" ===
                    transactionType
                ) {
                    // overrule both
                    current.source_id =
                        returnArray[0].source_id;
                    current.source_name =
                        returnArray[0].source_name;
                    current.destination_id =
                        returnArray[0].destination_id;
                    current.destination_name =
                        returnArray[0].destination_name;
                }
                // console.log("Overrule depending on ", transactionType);
            }

            current.type =
                transactionType;

            // remove stuff if reconciled:
            if (
                true ===
                entry.reconciled
            ) {
                delete current.amount;
                delete current.currency_code;
                delete current.foreign_amount;
                delete current.foreign_currency_code;
                delete current.source_id;
                delete current.source_name;
                delete current.destination_id;
                delete current.destination_name;
            }

            returnArray.push(
                current,
            );
        }
    }
    return returnArray;
}
