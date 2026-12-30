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
import sidebar from "../../pages/shared/sidebar.js";
import dates from "../shared/dates.js";
import Get from "../../api/model/transaction/get.js";
import Alpine from "@alpinejs/csp";
import i18next from "i18next";
import { getVariable } from "../../store/get-variable.js";
import { setVariable } from "../../store/set-variable.js";
import formatMoney from "../../util/format-money.js";
import formatDate from "../../util/format-date.js";

import {
    getSortInstructions,
    initFromLocalStorage,
    initFromQueryParams,
    launchSortableTable,
    respondToSortChange, storeFilterAndSort,
    updateHistory
} from "../shared/sortable-tables.js";
import { getViewRange } from "../../support/get-viewrange.js";

window.enableDates = false;

let index = function() {
    return {
        loadingPage: true,
        enabledTransactions: false,
        count: 0,
        listPageSize: 50,
        objectType: 'all',
        convertToPrimary: false,

        // transaction specific date range settings
        transactionGroups: {},
        groupedObjects: {},
        dateRangeSource: "static", // or 'session' or 'url'

        // options for visible columns:
        visibleColumnsAll: ["icon", "date", "time", "description", "amount", "running_balance", "date", "source_account", "destination_account", "category", "budget", "tags", "attachments", "notes"],
        visibleColumnsDefault: ["icon", "date", "description", "amount", "date", "source_account", "destination_account"],
        visibleColumns: [],
        visibleColumnOption: "t_index_visible_columns",

        dateFormat: null,
        timeFormat: null,
        locale: 'en-US',
        i18next: null,
        anonymous: false,


        // sortable table
        storageKey: "transactions",
        pageNavUrl: "./transactions/",
        defaultSortColumns: { main: "date" },
        defaultSortDirections: { main: "desc" },
        defaultPages: { main: 1, },
        defaultFilters: {},
        filter: {},

        // meta info for transactions:
        attachments: {},
        loadingAttachments: {},
        loadedAttachments: {},

        // methods:
        initFromLocalStorage: initFromLocalStorage,
        initFromQueryParams: initFromQueryParams,
        getSortInstructions: getSortInstructions,
        storeFilterAndSort: storeFilterAndSort,
        launchSortableTable: launchSortableTable,
        respondToSortChange: respondToSortChange,
        updateHistory: updateHistory,
        formatMoney: formatMoney,
        formatDate: formatDate,
        sortableTable: null,

        init() {
            const address = window.location.href.split("?")[0].split("/");
            this.objectType = address[address.length - 1].substring(0, 15);
            this.convertToPrimary = window.store.get("convert_to_primary");
            this.locale = window.__localeId__;

            // basic count for empty page thing.
            // will be some kind of copy/past thing but no matter.
            // it still needs params, you see.
            new Get()
                .list({
                    limit: 1,
                    page: 1,
                    type: this.objectType
                })
                .then((response) => {
                    this.count = response.data.data.length;
                });

            this.i18next = i18next;
            this.dateFormat = i18next.t("config.month_and_day_fns");
            this.timeFormat = i18next.t("config.time_no_minutes_fns");
            this.anonymous = window.store.get("anonymous");

            this.initFromLocalStorage();
            this.initFromQueryParams();

            document.addEventListener("sortable-table-sort-change", this.respondToSortChange.bind(this));

            // prep work for visible columns.
            getVariable(this.visibleColumnOption, this.visibleColumnsDefault).then((visibleColumns) => {
                this.visibleColumns = visibleColumns;

                // after setting the variable, add a watch to update it in the database.
                this.$watch("visibleColumns", (value) => {
                    setVariable(this.visibleColumnOption, value);
                });
            });

            this.loadingPage = false;
            // this.count = 1;

            // TODO somewhere here must be the correct Get object to download transactions
            // see also above for the count thing.
            getVariable("listpagesize").then((listPageSize) => {
                this.listPageSize = listPageSize;
                this.downloadObjects();
            });

        },
        downloadObjects() {
            console.log("Now in downloadObjects()");
            this.convertToPrimary = window.store.get("convert_to_primary");
            // const locale = window.store.get("locale");
            const viewRange = window.store.get("viewrange");
            const today = new Date();
            const range = getViewRange(viewRange, today);
            const start = range.start;
            const end = range.end;
            // TODO overrule if dateRangeSource = 'session' or 'url'

            console.log("Start and end are:", start, end);
            let sort = this.getSortInstructions(null);
            let page;


            page = 1;
            if (null !== this.sortableTable) {
                page = this.sortableTable.pages["ungrouped"];
            }


            this.groupedObjects = {};
            this.transactionGroups = {
                sortInstructions: sort,
                specificSortInstructions: {},
                differentSortInstructions: false,
                page: page,
                items: [],
                total: 0
            };

            const defaultFilters = Alpine.raw(this.defaultFilters);
            let filter = JSON.parse(JSON.stringify(this.filter))["main"] ?? {};

            if (Object.hasOwn(defaultFilters, "ungrouped")) {
                filter = defaultFilters.ungrouped ?? {};
            }

            let downloadParams = {
                sort: sort,
                start: start,
                end: end,
                limit: this.listPageSize,
                page: page,
                filter: filter,
                type: this.objectType
            };

            console.log("Download parameters are:", downloadParams);
            new Get()
                .list(downloadParams)
                .then((response) => {
                    console.log("Downloaded transactions:", response.data.data);
                    // safety catch for search.
                    for (let i = 0; i < response.data.data.length; i++) {
                        if (Object.hasOwn(response.data.data, i)) {
                            if(0 === i) {
                                // console.log(response.data.meta.pagination.total);
                                this.transactionGroups.total = parseInt(response.data.meta.pagination.total);
                            }
                            let current = response.data.data[i];
                            // console.log(current);
                            let specificSort = this.getSortInstructions("ungrouped");
                            this.transactionGroups.specificSortInstructions = specificSort;
                            this.transactionGroups.differentSortInstructions = specificSort !== sort;
                            // this.transactionGroups.total += 1;

                            // we will stop adding items to this group once the list page size is reached.
                            // unless we must do a resorting later on.
                            if (this.transactionGroups.items.length >= this.listPageSize && false === this.transactionGroups.differentSortInstructions) {
                                continue;
                            }

                            let id = parseInt(current.id);
                            this.attachments[id] = Object.hasOwn(this.attachments, id) ? this.attachments[id] : 0;
                            this.loadingAttachments[id] = true;
                            this.loadedAttachments[id] = Object.hasOwn(this.loadedAttachments, id) ? this.loadedAttachments[id] : false;
                            let transactionGroup = {
                                id: id,
                                group_title: current.attributes.group_title,
                                transactions: [

                                ]
                            };
                            for(let j = 0; j < current.attributes.transactions.length; j++) {
                                let ct = current.attributes.transactions[j];
                                console.log(ct);
                                let transaction = {
                                    id: parseInt(ct.transaction_journal_id),
                                    type: ct.type,
                                    reconciled: ct.reconciled,
                                    date: ct.date,
                                    description: ct.description,
                                    amount: ct.amount,
                                    currency_code: ct.currency_code,
                                    amount_float: parseFloat(ct.amount),
                                    // source account:
                                    source: {
                                        id: parseInt(ct.source_id),
                                        name: ct.source_name,
                                        type: ct.source_type
                                    },
                                    destination: {
                                        id: parseInt(ct.destination_id),
                                        name: ct.destination_name,
                                        type: ct.destination_type
                                    },
                                    category: {
                                        id: null === ct.category_id ? 0 : parseInt(ct.category_id),
                                        name: ct.category_name
                                    },
                                    budget: {
                                        id: null === ct.budget_id ? 0 : parseInt(ct.budget_id),
                                        name: ct.budget_name
                                    },
                                    tags: ct.tags,
                                    notes: ct.notes,
                                }
                                if(this.convertToPrimary) {
                                    transaction.amount = ct.pc_amount;
                                    transaction.currency_code = ct.pc_currency_code;
                                    transaction.amount_float = parseFloat(ct.pc_amount);
                                }
                                //transaction.amount_float = parseFloat(transaction.amount);
                                //console.log(transaction);
                                transactionGroup.transactions.push(transaction);
                            }

                            //                 if (!this.convertToPrimary && subscription.active) {
                            //                     this.totalSubscriptions[group][cc] += this.amountPerPeriod(subscription.amount, current.attributes.repeat_freq, current.attributes.skip);
                            //                     // this.totalExpectedSubscriptions;
                            //                     //this.sums[group][cc] += current.attributes.current_balance_float;
                            //                     //this.debts[group][cc] += current.attributes.debt_amount_float;
                            //                     //this.differences[group][cc] += current.attributes.balance_difference_float;
                            //                 }
                            //                 if (this.convertToPrimary && subscription.active) {
                            //                     this.totalSubscriptions[group][pcc] += this.amountPerPeriod(subscription.pc_amount, current.attributes.repeat_freq, current.attributes.skip);
                            //                     //this.sums[group][pcc] += current.attributes.pc_current_balance_float;
                            //                     //this.debts[group][pcc] += current.attributes.pc_debt_amount_float;
                            //                     //this.differences[group][pcc] += current.attributes.pc_balance_difference_float;
                            //                 }
                            //
                            //
                            this.transactionGroups.items.push(transactionGroup);
                            //                 this.countAttachments(id);
                        }
                    }

                })
                .then(() => {
                    // create sortable table thing.
                    let all = {"ungrouped": this.transactionGroups};
                    this.launchSortableTable(all);
                    this.loadingPage = false;
                });
        }
    };
};

const comps = {
    index,
    sidebar,
    dates
};

function loadPage(comps) {
    // console.log('loadPage');
    Object.keys(comps).forEach((comp) => {
        let data = comps[comp]();
        Alpine.data(comp, () => data);
        // console.log(comp);
    });
    Alpine.start();
}

// wait for load until bootstrapped event is received.
document.addEventListener("firefly-iii-bootstrapped", () => {
    // console.log('Loaded through event listener.');
    loadPage(comps);
});
// or is bootstrapped before event is triggered.
if (window.bootstrapped) {
    // console.log('Loaded through window variable.');
    loadPage(comps);
}
