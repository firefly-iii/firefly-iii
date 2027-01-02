/*
 * index.js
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
import formatMoney from "../../util/format-money.js";
import formatDate from "../../util/format-date.js";
import i18next from "i18next";
import { getVariable } from "../../store/get-variable.js";
import { setVariable } from "../../store/set-variable.js";
import { getSortInstructions, initFromLocalStorage, initFromQueryParams, launchSortableTable, respondToSortChange, sortGroupedObjects, storeFilterAndSort, updateHistory } from "../shared/sortable-tables.js";
import Get from "../../api/model/subscription/get.js";
import Put from "../../api/model/subscription/put.js";
import { addDrag } from "../shared/drag-and-droppable-rows.js";
import { getViewRange } from "../../support/get-viewrange.js";

window.enableDates = false;

let index = function () {
    return {
        // necessary for index
        listPageSize: 50,
        i18next: null,
        anonymous: false,
        loadingPage: true,
        convertToPrimary: false,
        active: true,
        dateFormat: "PP",

        // grouped objects per object group.
        groupedObjects: {},
        attachments: {},
        loadingAttachments: {},
        loadedAttachments: {},
        rules: {},
        loadingRules: {},
        loadedRules: {},
        count: 0,

        // sums for in the table footer.
        // - total of all active subscriptions
        // - total of all active and expected this period subscriptions.
        // - total of all active but not yet paid subscriptions.
        totalSubscriptions: {},
        totalExpectedSubscriptions: {},
        totalUnpaidSubscriptions: {},
        totalPaidSubscriptions: {},

        // default settings for sortable tables.
        storageKey: "subscriptions",
        defaultSortColumns: { main: "order" },
        defaultSortDirections: {
            main: "asc",
        },
        defaultPages: {
            main: 1,
        },
        defaultFilters: {},
        pageNavUrl: "./subscriptions/",
        filter: {},

        // options for visible columns:
        visibleColumnsAll: ["order", "rules", "amount", "last_paid_date", "next_expected_match", "repeat_freq"],
        visibleColumnsDefault: ["order", "amount", "last_paid_date", "next_expected_match", "repeat_freq"],
        visibleColumns: [],
        visibleColumnOption: "subscriptions_visible_columns",

        // methods for visible columns:
        columnVisible(column) {
            return this.visibleColumns.includes(column);
        },
        changeColumnVisibility(column) {
            if (this.columnVisible(column)) {
                this.visibleColumns = this.visibleColumns.filter((c) => c !== column);
                return;
            }
            this.visibleColumns.push(column);
        },

        // sort functions, imported
        formatMoney: formatMoney,
        formatDate: formatDate,
        updateHistory: updateHistory,
        initFromLocalStorage: initFromLocalStorage,
        initFromQueryParams: initFromQueryParams,
        storeFilterAndSort: storeFilterAndSort,
        respondToSortChange: respondToSortChange,
        launchSortableTable: launchSortableTable,
        getSortInstructions: getSortInstructions,
        sortableTable: null,

        init() {
            // basic count for empty page thing.
            new Get()
                .list({
                    limit: 1,
                    page: 1,
                })
                .then((response) => {
                    this.count = response.data.data.length;
                });
            this.dateFormat = i18next.t("config.month_and_day_fns");
            this.i18next = i18next;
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

            // respond to drag and drop.
            getVariable("list_page_size").then((listPageSize) => {
                this.listPageSize = listPageSize;
                this.downloadObjects(null);

                // watch for changes in the sortable table instructions.
                document.addEventListener("firefly-iii-drag-complete", (e) => {
                    for (let i = 0; i < e.detail.length; i++) {
                        if (Object.hasOwn(e.detail, i)) {
                            let item = e.detail[i];
                            if (item.order !== item.currentOrder) {
                                // PUT new order to system.
                                new Put().put(
                                    {
                                        order: item.order,
                                    },
                                    {
                                        id: item.id,
                                    },
                                );

                                // save new order as current order in the row.
                                document.querySelector(`tr[data-id="${item.id}"]`).setAttribute("data-current-order", item.order);
                            }
                        }
                    }
                });
            });
        },

        downloadObjects(tableId) {
            // console.log('Now in downloadObjects("' + tableId + '")');
            this.convertToPrimary = window.store.get("convert_to_primary");
            let downloadParams = {};
            const locale = window.store.get("locale");
            const viewRange = window.store.get("view_range");
            const today = new Date();
            const range = getViewRange(viewRange, today);
            const start = range.start;
            const end = range.end;

            //        // give the end some extra space when the user has last7, last30 or last90.
            //        if ('last7' === $viewRange || 'last30' === $viewRange) {
            //            $end->addDays(30);
            //        }
            //        if ('last90' === $viewRange) {
            //            $end->addDays(90);
            //        }

            // console.log("Start and end are:", start, end);
            let downloadedObjectGroups = {};
            const fallBackId = null === tableId ? "ungrouped" : tableId;
            let sort = this.getSortInstructions(tableId);
            let page;

            if (null === tableId) {
                // reset all:
                this.groupedObjects = {};
                this.totalSubscriptions = {};
                this.totalExpectedSubscriptions = {};
                this.totalUnpaidSubscriptions = {};

                page = 1;
                if (null !== this.sortableTable) {
                    page = this.sortableTable.pages["ungrouped"];
                }

                const defaultFilters = Alpine.raw(this.defaultFilters);
                let filter = JSON.parse(JSON.stringify(this.filter))["main"] ?? {};

                if (Object.hasOwn(defaultFilters, "ungrouped")) {
                    filter = defaultFilters.ungrouped ?? {};
                }

                downloadParams = {
                    sort: sort,
                    start: start,
                    end: end,
                    limit: 1337,
                    page: page,
                    filter: filter,
                };
                // empty the sum:
                this.totalExpectedSubscriptions.ungrouped = {};
            }

            if (null !== tableId) {
                this.totalSubscriptions[tableId] = {};
                // update filter:
                let page = this.sortableTable.pages[tableId];
                let filter = JSON.parse(JSON.stringify(this.filter))[tableId];
                filter.object_group_id = 0;
                if ("ungrouped" !== tableId) {
                    filter.object_group_id = parseInt(tableId.split("_")[1]);
                    this.totalExpectedSubscriptions["group_" + filter.object_group_id] = {};
                }
                if ("ungrouped" === tableId) {
                    this.totalExpectedSubscriptions.ungrouped = {};
                }
                downloadParams = {
                    sort: sort,
                    page: page,
                    start: start,
                    end: end,
                    filter: filter, // same.
                };
                this.groupedObjects[tableId] = {
                    items: [],
                };
            }
            // console.log("Download parameters are:", downloadParams);
            new Get()
                .list(downloadParams)
                .then((response) => {
                    // safety catch for search.
                    if (null !== this.sortableTable) {
                        this.sortableTable.totalPages[fallBackId] = parseInt(response.data.meta.pagination.total_pages);
                        const length = response.data.data.length;
                        if (this.sortableTable.totalPages[fallBackId] < this.sortableTable.pages[fallBackId] && 0 === length) {
                            //console.warn('Triggered search safety catch.');
                            this.sortableTable.pages[fallBackId] = this.sortableTable.totalPages[fallBackId];
                            this.downloadObjects(tableId);
                        }
                    }

                    // for "ungrouped", we know the object group id, we can at least prepare that array.
                    if (!Object.hasOwn(downloadedObjectGroups, "ungrouped")) {
                        let specificSort = this.getSortInstructions("ungrouped");
                        downloadedObjectGroups["ungrouped"] = {
                            group: "ungrouped",
                            object_group_id: 0,
                            sortInstructions: sort,
                            specificSortInstructions: specificSort,
                            differentSortInstructions: specificSort !== sort,
                            page: page,
                            id: 0,
                            title: "ungrouped",
                            order: 0,
                            items: [],
                            total: 0,
                        };
                    }

                    for (let i = 0; i < response.data.data.length; i++) {
                        if (Object.hasOwn(response.data.data, i)) {
                            let current = response.data.data[i];
                            //console.log(current);
                            let objectGroupTitle = current.attributes.object_group_title;
                            let objectGroupId = null === current.attributes.object_group_id ? 0 : parseInt(current.attributes.object_group_id);
                            let group = "ungrouped";

                            if (0 !== objectGroupId && null !== objectGroupTitle) {
                                group = "group_" + objectGroupId;
                            }

                            if (!Object.hasOwn(downloadedObjectGroups, group)) {
                                let specificSort = this.getSortInstructions(group);
                                downloadedObjectGroups[group] = {
                                    group: group,
                                    object_group_id: objectGroupId,
                                    sortInstructions: sort,
                                    specificSortInstructions: specificSort,
                                    differentSortInstructions: specificSort !== sort,
                                    page: page,
                                    id: null === current.attributes.object_group_id ? 0 : parseInt(current.attributes.object_group_id),
                                    title: null === current.attributes.object_group_title ? "ungrouped" : current.attributes.object_group_title,
                                    order: null === current.attributes.object_group_order ? 0 : parseInt(current.attributes.object_group_order),
                                    items: [],
                                    total: 0,
                                };
                            }
                            downloadedObjectGroups[group].total += 1;

                            // we will stop adding items to this group once the list page size is reached.
                            // unless we must do a resorting later on.
                            if (downloadedObjectGroups[group].items.length >= this.listPageSize && false === downloadedObjectGroups[group].differentSortInstructions) {
                                continue;
                            }

                            let cc = current.attributes.currency_code;
                            let pcc = current.attributes.primary_currency_code;
                            this.prepareSumArrays(group, cc);
                            this.prepareSumArrays(group, pcc);

                            let expiredEndDate = false;
                            let expiredExtensionDate = false;
                            if (null !== current.attributes.end_date) {
                                expiredEndDate = new Date(current.attributes.end_date) < new Date();
                            }
                            if (null !== current.attributes.extension_date) {
                                expiredExtensionDate = new Date(current.attributes.extension_date) < new Date();
                            }
                            let id = parseInt(current.id);
                            this.rules[id] = Object.hasOwn(this.rules, id) ? this.rules[id] : [];
                            this.attachments[id] = Object.hasOwn(this.attachments, id) ? this.attachments[id] : 0;
                            this.loadingAttachments[id] = true;
                            this.loadingRules[id] = true;
                            this.loadedAttachments[id] = Object.hasOwn(this.loadedAttachments, id) ? this.loadedAttachments[id] : false;
                            this.loadedRules[id] = Object.hasOwn(this.loadedRules, id) ? this.loadedRules[id] : false;
                            let subscription = {
                                id: id,
                                name: current.attributes.name,
                                active: current.attributes.active,
                                rules: [],

                                // amounts:
                                amount_min: current.attributes.amount_min,
                                amount_max: current.attributes.amount_max,
                                amount_min_formatted: formatMoney(current.attributes.amount_min, current.attributes.currency_code),
                                amount_max_formatted: formatMoney(current.attributes.amount_max, current.attributes.currency_code),
                                amount: (parseFloat(current.attributes.amount_min) + parseFloat(current.attributes.amount_max)) / 2,
                                amount_formatted: formatMoney((parseFloat(current.attributes.amount_min) + parseFloat(current.attributes.amount_max)) / 2, current.attributes.currency_code),
                                pc_amount_min: current.attributes.pc_amount_min,
                                pc_amount_max: current.attributes.pc_amount_max,
                                pc_amount_min_formatted: formatMoney(current.attributes.pc_amount_min, current.attributes.primary_currency_code),
                                pc_amount_max_formatted: formatMoney(current.attributes.pc_amount_max, current.attributes.primary_currency_code),
                                pc_amount_formatted: formatMoney((parseFloat(current.attributes.pc_amount_min) + parseFloat(current.attributes.pc_amount_max)) / 2, current.attributes.primary_currency_code),

                                // pay dates:
                                pay_dates: [],
                                paid_dates: [],

                                // other meta:
                                repeat_freq: i18next.t("firefly.repeat_freq_" + current.attributes.repeat_freq),
                                skip: 0 === parseInt(current.attributes.skip) ? "" : i18next.t("firefly.skips_over") + " " + current.attributes.skip,

                                // other dates:
                                end_date: null === current.attributes.end_date ? "" : formatDate(current.attributes.end_date, this.dateFormat, locale),
                                extension_date: null === current.attributes.extension_date ? "" : formatDate(current.attributes.extension_date, this.dateFormat, locale),
                                expired_end_date: expiredEndDate,
                                expired_extension_date: expiredExtensionDate,

                                //last_activity: lastActivity,
                                //no_last_activity: noLastActivity,
                                //last_activity_timestamp: lastActivityTimestamp,
                            };

                            // console.log('Amount:', subscription.amount);
                            // console.log('PC Amount:', subscription.pc_amount);

                            if (!this.convertToPrimary && subscription.active) {
                                this.totalSubscriptions[group][cc] += this.amountPerPeriod(subscription.amount, current.attributes.repeat_freq, current.attributes.skip);
                                // this.totalExpectedSubscriptions;
                                //this.sums[group][cc] += current.attributes.current_balance_float;
                                //this.debts[group][cc] += current.attributes.debt_amount_float;
                                //this.differences[group][cc] += current.attributes.balance_difference_float;
                            }
                            if (this.convertToPrimary && subscription.active) {
                                this.totalSubscriptions[group][pcc] += this.amountPerPeriod(subscription.pc_amount, current.attributes.repeat_freq, current.attributes.skip);
                                //this.sums[group][pcc] += current.attributes.pc_current_balance_float;
                                //this.debts[group][pcc] += current.attributes.pc_debt_amount_float;
                                //this.differences[group][pcc] += current.attributes.pc_balance_difference_float;
                            }

                            // collect paid information

                            for (let j = 0; j < current.attributes.paid_dates.length; j++) {
                                let currentPaid = current.attributes.paid_dates[j];
                                let item = {
                                    id: parseInt(currentPaid.transaction_group_id),
                                    date: formatDate(currentPaid.date, this.dateFormat, locale),
                                    amount: currentPaid.amount,
                                    amount_formatted: formatMoney(currentPaid.amount, current.attributes.currency_code),
                                    foreign_amount: currentPaid.foreign_amount,
                                    foreign_amount_formatted: formatMoney(currentPaid.foreign_amount, current.attributes.foreign_currency_code),
                                    pc_amount: currentPaid.pc_amount,
                                    pc_amount_formatted: formatMoney(currentPaid.pc_amount, current.attributes.primary_currency_code),
                                    pc_foreign_amount: currentPaid.pc_foreign_amount,
                                    pc_foreign_amount_formatted: formatMoney(currentPaid.pc_foreign_amount, current.attributes.primary_currency_code),
                                };
                                subscription.paid_dates.push(item);
                            }

                            if (subscription.active) {
                                // to be paid:
                                //console.log("processing pay dates for subscription", subscription.name);
                                for (let j = 0; j < current.attributes.pay_dates.length; j++) {
                                    let currentPayDate = new Date(current.attributes.pay_dates[j]);
                                    // only add for the current period
                                    if (currentPayDate >= start && currentPayDate <= end) {
                                        subscription.pay_dates.push(formatDate(currentPayDate, this.dateFormat, locale));

                                        // add to list of expected amounts for this period, if it is IN this period.
                                        if (!this.convertToPrimary) {
                                            this.totalExpectedSubscriptions[group][cc] += subscription.amount;
                                        }
                                        if (this.convertToPrimary) {
                                            this.totalExpectedSubscriptions[group][pcc] += subscription.pc_amount;
                                        }
                                    }
                                }
                            }

                            downloadedObjectGroups[group].items.push(subscription);
                            this.countAttachments(id);
                            this.getRules(id);
                        }
                    }
                    if (0 === downloadedObjectGroups["ungrouped"].items.length) {
                        // unset:
                        delete downloadedObjectGroups["ungrouped"];
                    }

                    // done with download
                    if (null !== tableId) {
                        this.sortableTable.loadingNewSorts[tableId] = false;
                        if (Object.hasOwn(downloadedObjectGroups, tableId) && Object.hasOwn(downloadedObjectGroups[tableId], "items")) {
                            this.groupedObjects[tableId].items = downloadedObjectGroups[tableId].items;
                        } else {
                            this.groupedObjects[tableId] = {
                                items: [],
                            };
                        }
                    }
                    if (null === tableId) {
                        downloadedObjectGroups = sortGroupedObjects(downloadedObjectGroups, this.listPageSize);
                        this.launchSortableTable(downloadedObjectGroups);
                    }
                })
                .then(() => {
                    // check for collapsed cards.
                    document.querySelectorAll(".subscriptions-card").forEach(function (v) {
                        let configName = "subscription-card-collapse-" + v.dataset.group;

                        // also listen for close and open.
                        v.addEventListener("collapsed.lte.card-widget", function (e) {
                            var box = e.currentTarget;
                            let configName = "subscription-card-collapse-" + box.dataset.group;
                            window.store.set(configName, "collapsed");
                        });
                        v.addEventListener("expanded.lte.card-widget", function (e) {
                            var box = e.currentTarget;
                            let configName = "subscription-card-collapse-" + box.dataset.group;
                            window.store.set(configName, "expanded");
                        });

                        if ("collapsed" === window.store.get(configName)) {
                            v.classList.add("collapsed-card");
                            return;
                        }
                    });
                    this.loadingPage = false;
                })
                .then(() => {
                    queueMicrotask(() => {
                        const tBodies = document.querySelectorAll(".sortable tbody");
                        console.log("Adding drag and drop to", tBodies.length, "tables.");
                        tBodies.forEach((tbody) => {
                            addDrag(tbody);
                        });
                    });
                });
        },
        submitInlineEdit(id, field, value) {
            let tableId;
            for (tableId in this.groupedObjects) {
                if (Object.hasOwn(this.groupedObjects, tableId)) {
                    for (let i = 0; i < this.groupedObjects[tableId].items.length; i++) {
                        if (id === this.groupedObjects[tableId].items[i].id) {
                            // submit, only change when comes back OK.
                            // needs loading screen?
                            let put = new Put();
                            let submission = {};
                            submission[field] = value;
                            put.put(submission, {
                                id: id,
                            })
                                .then(() => {
                                    this.groupedObjects[tableId].items[i][field] = value;
                                })
                                .catch((e) => {
                                    console.error(e);
                                });
                        }
                    }
                }
            }
        },
        amountPerPeriod(amount, repeatFreq, skip) {
            skip = parseInt(skip);
            skip = skip + 1;
            const viewRange = window.store.get("view_range");

            // merge some common cases:
            if ("monthly" === repeatFreq && "1M" === viewRange) {
                return amount;
            }
            if ("yearly" === repeatFreq && "1Y" === viewRange) {
                return amount;
            }

            const multipliers = { yearly: 1, "half-year": 2, quarterly: 4, monthly: 12, weekly: 52.17, daily: 365.24 };
            let totalAmount = amount * ((multipliers[repeatFreq] || 1) / skip);

            const division = {
                "1Y": 1,
                "6M": 2,
                "3M": 4,
                "1M": 12,
                "1W": 52.16,
                "1D": 365.24,
                YTD: 1,
                QTD: 4,
                MTD: 12,
                last7: 52.16,
                last30: 12,
                last90: 4,
                last365: 1,
            };
            return totalAmount / (division[viewRange] || 1);
        },
        countAttachments(subscriptionId) {
            if (false === this.loadedAttachments[subscriptionId]) {
                new Get()
                    .attachments(subscriptionId)
                    .then((response) => {
                        this.attachments[subscriptionId] = response.data.data.length;
                    })
                    .then(() => {
                        this.loadingAttachments[subscriptionId] = false;
                        this.loadedAttachments[subscriptionId] = true;
                    });
                return;
            }
            this.loadingAttachments[subscriptionId] = false;
            this.loadedAttachments[subscriptionId] = true;
        },
        getRules(subscriptionId) {
            if (false === this.loadedRules[subscriptionId]) {
                new Get()
                    .rules(subscriptionId)
                    .then((response) => {
                        this.rules[subscriptionId] = response.data.data;
                    })
                    .then(() => {
                        this.loadingRules[subscriptionId] = false;
                        this.loadedRules[subscriptionId] = true;
                    });
                return;
            }
            this.loadingRules[subscriptionId] = false;
            this.loadedRules[subscriptionId] = true;
        },
        prepareSumArrays(group, code) {
            this.totalSubscriptions[group] = this.totalSubscriptions[group] ?? {};
            this.totalExpectedSubscriptions[group] = this.totalExpectedSubscriptions[group] ?? {};
            this.totalUnpaidSubscriptions[group] = this.totalUnpaidSubscriptions[group] ?? {};

            // now add for code:
            this.totalSubscriptions[group][code] = this.totalSubscriptions[group][code] ?? 0;
            this.totalExpectedSubscriptions[group][code] = this.totalExpectedSubscriptions[group][code] ?? 0;
            this.totalUnpaidSubscriptions[group][code] = this.totalUnpaidSubscriptions[group][code] ?? 0;
            // console.log("prepareSumArrays: Total is now", this.totalSubscriptions);
        },
    };
};

const comps = {
    index,
    sidebar,
    dates,
};

function loadPage(comps) {
    Object.keys(comps).forEach((comp) => {
        let data = comps[comp]();
        Alpine.data(comp, () => data);
    });
    Alpine.start();
}

// wait for load until bootstrapped event is received.
document.addEventListener("firefly-iii-bootstrapped", () => {
    loadPage(comps);
});
// or is bootstrapped before event is triggered.
if (window.bootstrapped) {
    loadPage(comps);
}
