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
import i18next from "i18next";
import Get from "../../api/model/account/get.js";
import GetAccounts from "../../api/model/account/get.js";
import GetTransactions from "../../api/model/transaction/get.js";
import GetBudgets from "../../api/model/budget/get.js";
import GetTags from "../../api/model/tag/get.js";
import GetCategories from "../../api/model/category/get.js";
import "@lekoala/combobox/define";
import "@lekoala/combobox/combobox.css";
import { getViewRange } from "../../support/get-viewrange.js";
import formatDate from "../../util/format-date.js";

window.enableDates = false;

let index = function () {
    return {
        i18next: null,
        formatDate: formatDate,

        // report type:
        reportTypes: ["default", "audit", "budget", "category", "tag", "double"],
        reportType: "default",

        // form data:
        userAccounts: {},
        userBudgets: {},
        userCategories: {},
        userTags: {},
        userDoubleAccounts: {},

        // loading indicators:
        loadingAccounts: true,
        loadingDates: true,
        loadingExtras: true,

        // form date ranges:
        start: "",
        end: "",
        startDate: null,
        endDate: null,

        // pre-selected dates:
        firstDate: null,
        lastDate: null,
        dateMoments: {},

        // report values:
        accounts: [],
        budgets: [],
        categories: [],
        tags: [],
        doubleAccounts: [],

        init() {
            // system variables.
            this.i18next = i18next;

            // set and collect report type and options:
            this.$watch("reportType", (newValue, oldValue) => {
                if (newValue !== oldValue) {
                    this.loadReportOptions();
                    // set cookie:
                    this.createCookie("report-type", newValue, 14);
                }
            });
            this.loadReportOptions(); // it's "default" at this point.
            // load data from cookies:
            const reportType = this.readCookie("report-type");
            if (this.reportTypes.includes(reportType)) {
                this.reportType = reportType;
            }

            // collect form data:
            this.loadAccounts();

            // generate pre-selectable date ranges:
            const viewRange = window.store.get("view_range");
            const today = new Date();
            const range = getViewRange(viewRange, today);
            this.startDate = range.start;
            this.endDate = range.end;
            this.start = formatDate(range.start, "yyyy-MM-dd");
            this.end = formatDate(range.end, "yyyy-MM-dd");
            this.firstDate = range.start;
            this.lastDate = range.end;
            this.loadDateRanges();

            // load selected form data from cookies.
            const accounts = this.readCookie("report-accounts");
            if (accounts !== null) {
                this.accounts = accounts.split(",").map((val) => parseInt(val));
            }
            const budgets = this.readCookie("report-budgets");
            if (budgets !== null) {
                this.budgets = budgets.split(",").map((val) => parseInt(val));
            }
            const categories = this.readCookie("report-categories");
            if (categories !== null) {
                this.categories = categories.split(",").map((val) => parseInt(val));
            }
            const tags = this.readCookie("report-tags");
            if (tags !== null) {
                this.tags = tags.split(",").map((val) => parseInt(val));
            }
            const doubleAccounts = this.readCookie("report-double");
            if (doubleAccounts !== null) {
                this.doubleAccounts = doubleAccounts.split(",").map((val) => parseInt(val));
            }

            const startStr = this.readCookie("report-start");
            const endStr = this.readCookie("report-end");
            if (startStr !== null && endStr !== null && startStr.length === 10 && endStr.length === 10) {
                this.startDate = new Date(startStr);
                this.endDate = new Date(endStr);
                this.start = startStr;
                this.end = endStr;
            }
        },
        loadDateRanges() {
            // get very first transaction:
            new GetTransactions().list({ limit: 1, sort: "date" }).then((response) => {
                this.firstDate = new Date();
                if (response.data.data.length > 0) {
                    this.firstDate = new Date(response.data.data[0].attributes.transactions[0].date);
                }
                let start = new Date(this.firstDate);
                while (start < this.lastDate) {
                    const year = start.getFullYear();
                    const quarter = Math.floor(start.getMonth() / 3) + 1;
                    const key = "Q" + quarter;
                    const yearRange = getViewRange("1Y", start);
                    const quarterRange = getViewRange("3M", start);
                    const monthRange = getViewRange("1M", start);
                    this.dateMoments[year] ??= {
                        title: formatDate(start, i18next.t("config.year_fns")),
                        quarters: {},
                        months: {},
                        start: formatDate(yearRange.start, "yyyy-MM-dd"),
                        end: formatDate(yearRange.end, "yyyy-MM-dd"),
                    };
                    this.dateMoments[year].quarters[key] ??= {
                        title: formatDate(start, i18next.t("config.quarter_fns")),
                        start: formatDate(quarterRange.start, "yyyy-MM-dd"),
                        end: formatDate(quarterRange.end, "yyyy-MM-dd"),
                    };

                    // add month to quarter array:
                    this.dateMoments[year].months["M" + (start.getMonth() + 1)] = {
                        title: formatDate(start, i18next.t("config.month_fns")),
                        start: formatDate(monthRange.start, "yyyy-MM-dd"),
                        end: formatDate(monthRange.end, "yyyy-MM-dd"),
                    };

                    // add a month to the first date:
                    let nextMonth = new Date(start.getFullYear(), start.getMonth() + 1, 1);
                    start = new Date(nextMonth);
                }
                queueMicrotask(() => {
                    //console.log(document.querySelectorAll(".date-select").length);
                    document.querySelectorAll(".date-select").forEach((el) => {
                        el.addEventListener("click", (event) => {
                            event.preventDefault();
                            const obj = event.currentTarget;
                            const start = obj.getAttribute("data-start");
                            const end = obj.getAttribute("data-end");
                            this.start = start;
                            this.end = end;
                            this.startDate = new Date(start);
                            this.endDate = new Date(end);
                            // console.log("Clicked on date range: ", start, end);
                            return false;
                        });
                    });
                });

                this.loadingDates = false;
            });
        },
        // TODO this is duplicate with dashboard.
        loadAccounts() {
            this.loadingAccounts = true;
            this.userAccounts = {};
            this.downloadAccounts(1);
        },
        // TODO this is duplicate with dashboard.
        downloadAccounts(page) {
            // assets_and_liabilities
            new Get()
                .list({
                    page: page,
                    type: "assets_and_liabilities",
                })
                .then((response) => {
                    for (let i = 0; i < response.data.data.length; i++) {
                        if (Object.hasOwn(response.data.data, i)) {
                            let current = response.data.data[i];
                            let groupId = null === current.attributes.object_group_id ? 0 : parseInt(current.attributes.object_group_id);
                            let groupTitle = current.attributes.object_group_title ?? i18next.t("firefly.default_group_title_name");
                            let groupOrder = current.attributes.object_group_order;

                            this.userAccounts[groupId] ??= {
                                id: groupId,
                                title: groupTitle,
                                order: groupOrder,
                                items: [],
                            };
                            if (!current.attributes.active) {
                                continue;
                            }

                            let account = {
                                id: current.id,
                                name: current.attributes.name,
                                type: current.attributes.type,
                            };

                            //console.log(current.attributes.name, current.attributes);
                            this.userAccounts[groupId].items.push(account);
                        }
                    }
                    let totalPages = parseInt(response.data.meta.pagination.total_pages);
                    if (totalPages > page) {
                        this.downloadAccounts(page + 1);
                        return;
                    }
                    // sort groups.
                    this.userAccounts = Object.values(this.userAccounts).sort((a, b) => a.order - b.order);
                    this.loadingAccounts = false;
                });
        },
        loadReportOptions() {
            //console.log("loadReportOptions: ", this.reportType);
            if ("default" === this.reportType || "audit" === this.reportType) {
                this.loadingExtras = false;
                return;
            }
            if ("budget" === this.reportType) {
                this.loadingExtras = true;
                this.loadBudgets();
                return;
            }
            if ("category" === this.reportType) {
                this.loadingExtras = true;
                this.loadCategories();
                return;
            }
            if ("tag" === this.reportType) {
                this.loadingExtras = true;
                this.loadTags();
                return;
            }
            if ("double" === this.reportType) {
                this.loadingExtras = true;
                this.loadDoubleAccounts();
                return;
            }
        },
        loadDoubleAccounts() {
            this.userDoubleAccounts = {};
            let accountNames = [];
            new GetAccounts()
                .list({ page: 1, type: "revenue", limit: 1337 })
                .then((response) => {
                    let all = response.data.data;
                    for (let i = 0; i < all.length; i++) {
                        if (Object.hasOwn(all, i)) {
                            let current = all[i];
                            accountNames.push(current.attributes.name);
                        }
                    }
                })
                .then(() => {
                    new GetAccounts().list({ page: 1, type: "expense", limit: 1337 }).then((response) => {
                        let all = response.data.data;
                        for (let i = 0; i < all.length; i++) {
                            if (Object.hasOwn(all, i)) {
                                let current = all[i];
                                let name = current.attributes.name;
                                let label = current.attributes.name;
                                if (null !== current.attributes.iban) {
                                    label += " (" + current.attributes.iban + ")";
                                }
                                if (accountNames.includes(name)) {
                                    this.userDoubleAccounts[current.id] = {
                                        id: current.id,
                                        label: label,
                                    };
                                }
                            }
                        }
                        this.loadingExtras = false;
                    });
                });
        },
        loadTags() {
            this.userTags = {};
            new GetTags().list({ page: 1, limit: 1337 }).then((response) => {
                let all = response.data.data;
                for (let i = 0; i < all.length; i++) {
                    if (Object.hasOwn(all, i)) {
                        let current = all[i];
                        let year = null === current.attributes.date ? i18next.t("firefly.no_date") : current.attributes.date.substring(0, 4);
                        let yearOrder = null === current.attributes.date ? 0 : parseInt(current.attributes.date.substring(0, 4));

                        this.userTags[year] ??= {
                            id: year,
                            title: year,
                            order: yearOrder,
                            items: [],
                        };

                        let tag = {
                            id: current.id,
                            tag: current.attributes.tag,
                        };

                        //console.log(current.attributes.name, current.attributes);
                        this.userTags[year].items.push(tag);
                    }
                }
                this.userTags = Object.values(this.userTags).sort((a, b) => a.order - b.order);
                this.loadingExtras = false;
            });
        },
        loadCategories() {
            this.userCategories = {};
            new GetCategories().list({ page: 1, limit: 1337 }).then((response) => {
                let all = response.data.data;
                for (let i = 0; i < all.length; i++) {
                    if (Object.hasOwn(all, i)) {
                        let current = all[i];
                        let groupId = null === current.attributes.object_group_id ? 0 : parseInt(current.attributes.object_group_id);
                        let groupTitle = current.attributes.object_group_title ?? i18next.t("firefly.default_group_title_name");
                        let groupOrder = current.attributes.object_group_order;

                        this.userCategories[groupId] ??= {
                            id: groupId,
                            title: groupTitle,
                            order: groupOrder,
                            items: [],
                        };

                        let category = {
                            id: current.id,
                            name: current.attributes.name,
                            type: current.attributes.type,
                        };

                        //console.log(current.attributes.name, current.attributes);
                        this.userCategories[groupId].items.push(category);
                    }
                }
                this.userCategories = Object.values(this.userCategories).sort((a, b) => a.order - b.order);
                this.loadingExtras = false;
            });
        },
        loadBudgets() {
            this.userBudgets = {};
            new GetBudgets().list({ page: 1, limit: 1337 }).then((response) => {
                let all = response.data.data;
                for (let i = 0; i < all.length; i++) {
                    if (Object.hasOwn(all, i)) {
                        let current = all[i];
                        let groupId = null === current.attributes.object_group_id ? 0 : parseInt(current.attributes.object_group_id);
                        let groupTitle = current.attributes.object_group_title ?? i18next.t("firefly.default_group_title_name");
                        let groupOrder = current.attributes.object_group_order;

                        this.userBudgets[groupId] ??= {
                            id: groupId,
                            title: groupTitle,
                            order: groupOrder,
                            items: [],
                        };
                        if (!current.attributes.active) {
                            continue;
                        }

                        let budget = {
                            id: current.id,
                            order: current.attributes.order,
                            name: current.attributes.name,
                            type: current.attributes.type,
                        };

                        //console.log(current.attributes.name, current.attributes);
                        this.userBudgets[groupId].items.push(budget);
                    }
                }
                this.userBudgets = Object.values(this.userBudgets).sort((a, b) => a.order - b.order);
                this.loadingExtras = false;
            });
        },
        submitForm() {
            // submit the form:
            this.createCookie("report-accounts", this.accounts, 14);
            this.createCookie("report-start", formatDate(this.startDate, "yyyy-MM-dd"), 14);
            this.createCookie("report-end", formatDate(this.endDate, "yyyy-MM-dd"), 14);

            if ("budget" === this.reportType) {
                this.createCookie("report-budgets", this.budgets, 14);
            }
            if ("category" === this.reportType) {
                this.createCookie("report-categories", this.categories, 14);
            }
            if ("tag" === this.reportType) {
                this.createCookie("report-tags", this.tags, 14);
            }
            if ("double" === this.reportType) {
                this.createCookie("report-double", this.doubleAccounts, 14);
            }

            return true;
        },
        readCookie(name) {
            var nameEQ = encodeURIComponent(name) + "=";
            var ca = document.cookie.split(";");
            for (var i = 0; i < ca.length; i++) {
                var c = ca[i];
                while (c.charAt(0) === " ") {
                    c = c.substring(1, c.length);
                }
                if (c.indexOf(nameEQ) === 0) {
                    return decodeURIComponent(c.substring(nameEQ.length, c.length));
                }
            }
            return null;
        },
        createCookie(name, value, days) {
            let expires = "";

            if (days) {
                let date = new Date();
                date.setTime(date.getTime() + days * 24 * 60 * 60 * 1000);
                expires = "; expires=" + date.toUTCString();
            }
            //console.log("createCookie: ", name, value, expires);
            document.cookie = encodeURIComponent(name) + "=" + encodeURIComponent(value) + expires + "; path=/";
        },
    };
};

const comps = {
    index,
    sidebar,
    dates,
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
