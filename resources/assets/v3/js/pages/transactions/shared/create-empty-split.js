/*
 * create-empty-split.js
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

export function getAccount() {
    return {
        id: "",
        name: "",
        alpine_name:
            "",
        disabled: false,
        loading: false,
    };
}

export function defaultErrorSet() {
    return {
        description:
            [],

        // amount information:
        amount: [],
        currency_code:
            [],
        foreign_amount:
            [],
        foreign_currency_code:
            [],

        // source and destination
        source_account:
            [],
        destination_account:
            [],

        // meta data information:
        budget_id:
            [],
        category_name:
            [],
        piggy_bank_id:
            [],
        bill_id:
            [],
        tags: [],
        notes: [],

        // other meta fields:
        internal_reference:
            [],
        external_url:
            [],

        // map
        latitude:
            [],
        longitude:
            [],
        zoom_level:
            [],

        // date and time
        date: [],
        interest_date:
            [],
        book_date:
            [],
        process_date:
            [],
        due_date:
            [],
        payment_date:
            [],
        invoice_date:
            [],
    };
}

export function createEmptySplit() {
    let now =
        new Date();
    let formatted =
        formatDate(
            now,
            "yyyy-MM-dd HH:mm",
        );
    return {
        transaction_journal_id: 0,
        description:
            "",
        reconciled: false,
        ogReconciled: false,

        // amount information:
        amount: "",
        currency_code:
            "EUR",
        foreign_amount:
            "",
        foreign_currency_code:
            "",

        // source and destination
        source_account:
            getAccount(),
        destination_account:
            getAccount(),

        // meta data information:
        budget_id:
            null,
        category_name:
            "",
        piggy_bank_id:
            null,
        bill_id: 0,
        tags: [],
        notes: "",

        // other meta fields:
        internal_reference:
            "",
        external_url:
            "",

        // map
        hasLocation: false,
        latitude:
            null,
        longitude:
            null,
        zoom_level:
            null,

        // date and time
        date: formatted,
        date_disabled: false,
        interest_date:
            "",
        book_date:
            "",
        process_date:
            "",
        due_date:
            "",
        payment_date:
            "",
        invoice_date:
            "",

        errors: defaultErrorSet(),
    };
}
