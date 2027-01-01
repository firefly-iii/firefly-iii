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
import boxes from "./boxes.js";
import Alpine from "@alpinejs/csp";
import Get from "../../api/model/piggy-bank/get.js";
import AccountGet from "../../api/model/account/get.js";
import SubscriptionGet from "../../api/model/subscription/get.js";
import formatMoney from "../../util/format-money.js";
import { setVariable } from "../../store/set-variable.js";
import { getVariables } from "../../store/get-variables.js";
import { drawMultiCurrencyChart } from "../../shared/draw-chart.js";
import SankeyChart from "../../shared/sankey-chart.js";
import formatDate from "../../util/format-date.js";
import ReleaseNotes from "../../api/system/release-notes.js";
import Post from "../../api/preferences/post.js";
import { Modal } from "bootstrap";
import i18next from "i18next";

let index = function () {
    return {
        piggyBanks: {},
        subscriptions: {},
        accounts: {},
        userAccounts: {},
        userAccountOrders: {},
        loadingAllAccounts: true,
        piggyBankCount: 0,
        subscriptionCount: 0,
        anonymous: false,
        loadingPiggyBanks: true,
        loadingSubscriptions: true,
        convertToPrimary: false,
        start: null,
        end: null,

        // keep reference to charts:
        accountChart: null,

        dashboard_piggy_banks: null,
        dashboard_account_chart: null,
        dashboard_budget_chart: null,
        dashboard_sankey_chart: null,
        dashboard_category_chart: null,
        dashboard_expense_account_chart: null,
        dashboard_revenue_account_chart: null,
        dashboard_subscriptions: null,
        frontpage_accounts: [],

        i18next: null,

        init() {
            this.start = new Date(window.store.get("start"));
            this.end = new Date(window.store.get("end"));
            this.i18next = i18next;
            this.convertToPrimary = window.store.get("convert_to_primary");
            // only if no tour!
            if (!window.showTour) {
                this.verifyWhatsNewDialog();
            }

            // watch page config:
            this.$watch("dashboard_piggy_banks", (newValue, oldValue) => {
                if (newValue !== oldValue) {
                    setVariable("dashboard_piggy_banks", newValue);
                    if (true === newValue) {
                        this.loadPiggyBanks();
                    }
                }
            });
            this.$watch("frontpage_accounts", (newValue, oldValue) => {
                if (newValue !== oldValue) {
                    setVariable("frontpage_accounts", newValue);
                    this.loadAccounts();
                    if (0 !== oldValue.length) {
                        //console.log("WILL REDRAW CHART [1]", newValue);
                        this.accountChart?.destroy();
                        drawMultiCurrencyChart("line", "api/v1/chart/account/overview?period=1D&start=" + formatDate(this.start, "yyyy-MM-dd") + "&end=" + formatDate(this.end, "yyyy-MM-dd"), "accounts-chart", this.anonymous, true, true).then(
                            (chart) => {
                                this.accountChart = chart;
                            },
                        );
                    }
                }
            });
            this.$watch("dashboard_subscriptions", (newValue, oldValue) => {
                if (newValue !== oldValue) {
                    setVariable("dashboard_subscriptions", newValue);
                    if (true === newValue) {
                        this.loadSubscriptions();
                    }
                }
            });

            this.$watch("dashboard_account_chart", (newValue, oldValue) => {
                if (newValue !== oldValue) {
                    setVariable("dashboard_account_chart", newValue);
                    if (true === newValue) {
                        drawMultiCurrencyChart("line", "api/v1/chart/account/overview?period=1D&start=" + formatDate(this.start, "yyyy-MM-dd") + "&end=" + formatDate(this.end, "yyyy-MM-dd"), "accounts-chart", this.anonymous, true, true).then(
                            (chart) => {
                                this.accountChart = chart;
                            },
                        );
                    }
                }
            });

            this.$watch("dashboard_budget_chart", (newValue, oldValue) => {
                if (newValue !== oldValue) {
                    setVariable("dashboard_budget_chart", newValue);
                    if (true === newValue) {
                        drawMultiCurrencyChart("stacked-column", "api/v1/chart/budget/overview-with-limits?start=" + formatDate(this.start, "yyyy-MM-dd") + "&end=" + formatDate(this.end, "yyyy-MM-dd"), "budgets-chart", this.anonymous, false, true);
                    }
                }
            });

            this.$watch("dashboard_sankey_chart", (newValue, oldValue) => {
                if (newValue !== oldValue) {
                    setVariable("dashboard_sankey_chart", newValue);
                    if (true === newValue) {
                        let sankey = new SankeyChart(this.start, this.end, this.anonymous, this.frontpage_accounts, "sankey-chart");
                        sankey.loadChart();
                    }
                }
            });

            this.$watch("dashboard_category_chart", (newValue, oldValue) => {
                if (newValue !== oldValue) {
                    setVariable("dashboard_category_chart", newValue);
                    if (true === newValue) {
                        drawMultiCurrencyChart("column", "api/v1/chart/category/overview?start=" + formatDate(this.start, "yyyy-MM-dd") + "&end=" + formatDate(this.end, "yyyy-MM-dd"), "categories-chart", this.anonymous, false, true);
                    }
                }
            });

            this.$watch("dashboard_expense_account_chart", (newValue, oldValue) => {
                if (newValue !== oldValue) {
                    setVariable("dashboard_expense_account_chart", newValue);
                    if (true === newValue) {
                        drawMultiCurrencyChart("column", "api/v1/chart/account/expense?start=" + formatDate(this.start, "yyyy-MM-dd") + "&end=" + formatDate(this.end, "yyyy-MM-dd"), "expense-accounts-chart", this.anonymous, false, true);
                    }
                }
            });

            this.$watch("dashboard_revenue_account_chart", (newValue, oldValue) => {
                if (newValue !== oldValue) {
                    setVariable("dashboard_revenue_account_chart", newValue);
                    if (true === newValue) {
                        drawMultiCurrencyChart("column", "api/v1/chart/account/revenue?start=" + formatDate(this.start, "yyyy-MM-dd") + "&end=" + formatDate(this.end, "yyyy-MM-dd"), "revenue-accounts-chart", this.anonymous, false, true);
                    }
                }
            });
            this.loadAllAccounts().then(() => {
                // console.log('Final after ALL');
                getVariables([
                    "anonymous",
                    "dashboard_subscriptions",
                    "dashboard_piggy_banks",
                    "dashboard_account_chart",
                    "dashboard_budget_chart",
                    "dashboard_category_chart",
                    "dashboard_sankey_chart",
                    "dashboard_expense_account_chart",
                    "dashboard_revenue_account_chart",
                    "frontpage_accounts",
                ]).then((values) => {
                    this.anonymous = values.anonymous;

                    this.frontpage_accounts = this.sortFrontPageAccounts(values.frontpage_accounts);
                    // store values, default to true:
                    this.dashboard_subscriptions = null === values.dashboard_subscriptions ? true : values.dashboard_subscriptions;
                    this.dashboard_piggy_banks = null === values.dashboard_piggy_banks ? true : values.dashboard_piggy_banks;
                    this.dashboard_account_chart = null === values.dashboard_account_chart ? true : values.dashboard_account_chart;
                    this.dashboard_budget_chart = null === values.dashboard_budget_chart ? true : values.dashboard_budget_chart;
                    this.dashboard_sankey_chart = null === values.dashboard_sankey_chart ? true : values.dashboard_sankey_chart;
                    this.dashboard_category_chart = null === values.dashboard_category_chart ? true : values.dashboard_category_chart;
                    this.dashboard_expense_account_chart = null === values.dashboard_expense_account_chart ? true : values.dashboard_expense_account_chart;
                    this.dashboard_revenue_account_chart = null === values.dashboard_revenue_account_chart ? true : values.dashboard_revenue_account_chart;
                });
            });
        },
        selectAccount(e) {
            const accountId = parseInt(e.currentTarget.value);
            const isChecked = e.currentTarget.checked;
            if (1 === this.frontpage_accounts.length && !isChecked) {
                e.currentTarget.checked = true;
                return;
            }
            let frontpageAccounts = this.frontpage_accounts;
            if (!isChecked) {
                frontpageAccounts = this.frontpage_accounts.filter((id) => id !== accountId);
            }
            if (isChecked) {
                frontpageAccounts.push(accountId);
            }
            this.frontpage_accounts = this.sortFrontPageAccounts(frontpageAccounts);
        },
        sortFrontPageAccounts(accounts) {
            return accounts.sort((a, b) => {
                const aIndex = this.userAccountOrders[a];
                const bIndex = this.userAccountOrders[b];
                return aIndex - bIndex;
            });
        },
        selectedAccount(accountId) {
            return this.frontpage_accounts.includes(accountId);
        },
        verifyWhatsNewDialog() {
            // get config, then get preference.
            const version = document.head.querySelector('meta[name="x-firefly-iii-version"]').content;
            const whatsNewDialog = "wn_" + version;
            const lastTimeDialog = "lt_" + version;
            getVariables([whatsNewDialog, lastTimeDialog]).then((values) => {
                const shownWhatsNewDialog = true === values[whatsNewDialog];
                const lastShowTime = null === values[lastTimeDialog] ? 0 : parseInt(values[lastTimeDialog]) * 1000;
                let showNewFeatures = false;
                if (0 === lastShowTime && !shownWhatsNewDialog) {
                    showNewFeatures = true;
                }
                if (!shownWhatsNewDialog && lastShowTime > 0) {
                    const now = new Date().getTime();
                    const diff = now - lastShowTime;
                    const diffInDays = diff / (1000 * 60 * 60 * 24);
                    if (diffInDays > 2) {
                        showNewFeatures = true;
                    }
                }
                if (showNewFeatures) {
                    this.showWhatsNewDialog(whatsNewDialog, lastTimeDialog);
                }
            });
        },
        showWhatsNewDialog(whatsNewDialog, lastTimeDialog) {
            new ReleaseNotes().get().then((notes) => {
                let releaseNotes = notes.data.release_notes;
                let version = notes.data.version;
                if (!version.startsWith("develop")) {
                    version = "v" + version;
                }
                if (null === releaseNotes) {
                    // console.log("Release notes are NULL");
                    // mark as seen by submitting a preference.
                    // TODO make a function.
                    const now = parseInt(new Date().getTime() / 1000);
                    new Post().post(whatsNewDialog, true);
                    new Post().post(lastTimeDialog, now);
                    window[whatsNewDialog] = true;
                    window[lastTimeDialog] = now;
                    window.store.set(whatsNewDialog, true);
                    window.store.set(lastTimeDialog, now);
                }
                if (null !== releaseNotes) {
                    let element = document.getElementById("releaseNotesModal");
                    let modal = new Modal(element, {});
                    element.querySelector(".modal-title").innerHTML = i18next.t("firefly.release_notes_title", {
                        version: version,
                    });
                    element.querySelector(".modal-body").innerHTML = releaseNotes;
                    modal.show();
                    element.addEventListener("hidden.bs.modal", function () {
                        let checkBox = document.getElementById("revisitCheckbox");
                        const revisit = !checkBox.checked;
                        const now = parseInt(new Date().getTime() / 1000);
                        new Post().post(whatsNewDialog, revisit);
                        new Post().post(lastTimeDialog, now);
                        window[whatsNewDialog] = revisit;
                        window[lastTimeDialog] = now;
                        window.store.set(whatsNewDialog, revisit);
                        window.store.set(lastTimeDialog, now);
                    });
                }
            });
        },
        loadPiggyBanks() {
            this.piggyBanks = {};
            this.piggyBankCount = 0;
            this.downloadPiggyBanks(1);
        },
        loadAccounts() {
            this.accounts = {};
            //console.log("Loading accounts for frontpage_accounts: ", this.frontpage_accounts);
            for (let i = 0; i < this.frontpage_accounts.length; i++) {
                let accountId = this.frontpage_accounts[i];
                this.loadAccount(accountId);
            }
        },
        loadAllAccounts() {
            this.loadingAllAccounts = true;
            this.userAccounts = {};
            return this.downloadAllAccounts(1);
        },
        isCheckedAccount(accountId) {
            accountId = parseInt(accountId);
            return this.frontpage_accounts.includes(accountId);
        },

        downloadAllAccounts(page) {
            return new AccountGet()
                .list({
                    page: page,
                    limit: 1337,
                    sort: "order",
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
                                id: parseInt(current.id),
                                name: current.attributes.name,
                                type: current.attributes.type,
                                order: parseInt(current.attributes.order),
                            };

                            //console.log(current.attributes.name, current.attributes);
                            this.userAccounts[groupId].items.push(account);
                            this.userAccountOrders[parseInt(current.id)] = parseInt(current.attributes.order);
                        }
                    }
                    let totalPages = parseInt(response.data.meta.pagination.total_pages);
                    if (totalPages > page) {
                        return this.downloadAllAccounts(page + 1);
                    }
                    // sort groups.
                    this.userAccounts = Object.values(this.userAccounts).sort((a, b) => a.order - b.order);
                    this.loadingAllAccounts = false;
                });
        },
        loadAccount(accountId) {
            //console.log("Loading account: ", accountId);
            const key = "account_" + accountId;
            this.accounts[key] ??= {
                id: accountId,
                name: "",
                balance: "",
                balance_date: "",
                loading: true,
                items: [],
            };
            // get transactions and account info at the same time,
            new AccountGet().get(accountId).then((response) => {
                let current = response.data.data;
                //console.log(current);
                this.accounts[key].name = current.attributes.name;
                this.accounts[key].balance = formatMoney(current.attributes.current_balance, current.attributes.currency_code);
                this.accounts[key].balance_date = current.attributes.current_balance_date;
                if (this.anonymous) {
                    this.accounts[key].balance = formatMoney(0, current.attributes.currency_code);
                }
                if (this.anonymous && this.convertToPrimary) {
                    this.accounts[key].balance = formatMoney(current.attributes.pc_current_balance, current.attributes.primary_currency_code);
                }
            });

            let icons = {
                withdrawal: "bi-arrow-left",
                deposit: "bi-arrow-right",
                transfer: "bi-arrow-left-right",
            };

            new AccountGet().transactions(accountId, { limit: 10, start: this.start, end: this.end }).then((response) => {
                let all = response.data.data;
                for (let i = 0; i < all.length; i++) {
                    if (Object.hasOwn(all, i)) {
                        let group = all[i];
                        // console.log(group);
                        for (let j = 0; j < group.attributes.transactions.length; j++) {
                            if (Object.hasOwn(group.attributes.transactions, j)) {
                                let current = group.attributes.transactions[j];
                                let floatAmount = parseFloat(current.amount);
                                let currencyCode = current.currency_code;
                                let amountClass = "money-transfer";

                                if (this.convertToPrimary) {
                                    floatAmount = parseFloat(current.pc_amount);
                                    currencyCode = current.primary_currency_code;
                                }
                                if ("withdrawal" === current.type) {
                                    floatAmount = -1 * floatAmount;
                                    amountClass = "money-negative";
                                }
                                if ("deposit" === current.type) {
                                    amountClass = "money-positive";
                                }
                                if ("transfer" === current.type && parseInt(current.source_id) === accountId) {
                                    floatAmount = -1 * floatAmount;
                                }

                                if (this.anonymous) {
                                    floatAmount = 0;
                                }

                                let transaction = {
                                    id: group.id,
                                    journal_id: current.transaction_journal_id,
                                    type: current.type,
                                    icon: icons[current.type] ?? "bi-question",
                                    group_title: group.attributes.group_title,
                                    description: current.description,
                                    amount: formatMoney(floatAmount, currencyCode),
                                    amount_class: amountClass,
                                };
                                this.accounts[key].items.push(transaction);
                            }
                        }
                        // this.accounts[key].items.push(transaction);
                    }
                }
                this.accounts[key].loading = false;
            });
        },
        downloadPiggyBanks(page) {
            new Get()
                .list({
                    page: page,
                })
                .then((response) => {
                    for (let i = 0; i < response.data.data.length; i++) {
                        if (Object.hasOwn(response.data.data, i)) {
                            let current = response.data.data[i];

                            let currentAmount = null === current.attributes.current_amount ? "0" : current.attributes.current_amount;
                            let groupId = null === current.attributes.object_group_id ? 0 : parseInt(current.attributes.object_group_id);
                            let targetAmount = null === current.attributes.target_amount ? "0" : current.attributes.target_amount;
                            let groupOrder = current.attributes.object_group_order;
                            let groupTitle = current.attributes.object_group_title ?? i18next.t("firefly.default_group_title_name");
                            if (0.0 === parseFloat(currentAmount)) {
                                continue;
                            }
                            if (parseFloat(currentAmount) === parseFloat(targetAmount)) {
                                continue;
                            }
                            this.piggyBanks[groupId] ??= {
                                id: groupId,
                                title: groupTitle,
                                order: groupOrder,
                                items: [],
                            };

                            let piggy = {
                                id: current.id,
                                name: current.attributes.name,
                                percentage: null === current.attributes.percentage ? 0 : parseInt(current.attributes.percentage),
                                amount: formatMoney(currentAmount, current.attributes.currency_code) + " / " + formatMoney(targetAmount, current.attributes.currency_code),
                            };
                            if (null === current.attributes.target_amount) {
                                piggy.amount = formatMoney(currentAmount, current.attributes.currency_code) + " / ∞";
                            }
                            if (this.anonymous) {
                                piggy.amount = "- / -";
                            }

                            this.piggyBanks[groupId].items.push(piggy);
                            this.piggyBankCount++;
                        }
                    }

                    let totalPages = parseInt(response.data.meta.pagination.total_pages);
                    if (totalPages > page) {
                        this.downloadPiggyBanks(page + 1);
                        return;
                    }
                    // sort groups.
                    this.piggyBanks = Object.values(this.piggyBanks).sort((a, b) => a.order - b.order);
                    this.loadingPiggyBanks = false;
                    // console.log("Loaded piggy banks: ", this.piggyBanks);
                });
        },
        loadSubscriptions() {
            this.subscriptions = {};
            this.subscriptionCount = 0;
            this.downloadSubscriptions(1);
        },
        downloadSubscriptions(page) {
            new SubscriptionGet()
                .list({
                    page: page,
                    start: formatDate(this.start, "yyyy-MM-dd"),
                    end: formatDate(this.end, "yyyy-MM-dd"),
                })
                .then((response) => {
                    for (let i = 0; i < response.data.data.length; i++) {
                        if (Object.hasOwn(response.data.data, i)) {
                            let current = response.data.data[i];
                            let groupId = null === current.attributes.object_group_id ? 0 : parseInt(current.attributes.object_group_id);
                            let groupTitle = current.attributes.object_group_title ?? i18next.t("firefly.default_group_title_name");
                            let groupOrder = current.attributes.object_group_order;
                            this.subscriptions[groupId] ??= {
                                id: groupId,
                                title: groupTitle,
                                order: groupOrder,
                                items: [],
                            };
                            if (!current.attributes.active) {
                                continue;
                            }
                            let include = false;
                            for (let j = 0; j < current.attributes.pay_dates.length; j++) {
                                let payDate = new Date(current.attributes.pay_dates[j]);
                                if (payDate >= this.start && payDate <= this.end) {
                                    include = true;
                                    break;
                                }
                            }
                            if (!include) {
                                continue;
                            }
                            let currencyCode = current.attributes.currency_code;
                            let key = "amount_avg";
                            if (this.convertToPrimary) {
                                currencyCode = current.attributes.primary_currency_code;
                                key = "pc_amount_avg";
                            }

                            let subscription = {
                                id: current.id,
                                name: current.attributes.name,
                                amount: formatMoney(current.attributes[key], currencyCode),
                            };
                            if (this.anonymous) {
                                subscription.amount = formatMoney("0", currencyCode);
                            }
                            //console.log(current.attributes.name, current.attributes);
                            this.subscriptions[groupId].items.push(subscription);
                            this.subscriptionCount++;
                        }
                    }
                    let totalPages = parseInt(response.data.meta.pagination.total_pages);
                    if (totalPages > page) {
                        this.downloadSubscriptions(page + 1);
                        return;
                    }
                    // sort groups.
                    this.subscriptions = Object.values(this.subscriptions).sort((a, b) => a.order - b.order);
                    this.loadingSubscriptions = false;
                });
        },
    };
};

const comps = {
    index,
    sidebar,
    boxes,
    dates,
};

function loadPage(comps) {
    // console.log("loadPage");
    Object.keys(comps).forEach((comp) => {
        let data = comps[comp]();
        Alpine.data(comp, () => data);
        // console.log(comp);
    });
    Alpine.start();
}

// wait for load until bootstrapped event is received.
document.addEventListener("firefly-iii-bootstrapped", () => {
    // console.log("Loaded through event listener.");
    loadPage(comps);
});
// or is bootstrapped before event is triggered.
if (window.bootstrapped) {
    // console.log("Loaded through window variable.");
    loadPage(comps);
}
