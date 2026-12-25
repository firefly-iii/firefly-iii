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
import "@lekoala/combobox/define";
import "@lekoala/combobox/combobox.css";
import { getViewRange } from "../../support/get-viewrange.js";
import formatDate from "../../util/format-date.js";

window.enableDates = false;

let index = function() {
    return {
        i18next: null,
        reportTypes: [
            "default", "audit", "budget", "category", "tag", "double"
        ],
        reportType: "default",
        accounts: {},
        loadingAccounts: true,
        start: '',
        end: '',
        startDate: null,
        endDate: null,

        init() {
            this.i18next = i18next;
            this.loadAccounts();

            const viewRange = window.store.get("viewrange");
            const today = new Date();
            const range = getViewRange(viewRange, today);
            this.startDate = range.start;
            this.endDate = range.end;
            this.start = formatDate(range.start, "yyyy-MM-dd");
            this.end = formatDate(range.end, "yyyy-MM-dd");
        },
        loadAccounts() {
            this.loadingAccounts = true;
            this.accounts = {};
            this.downloadAccounts(1);
        },
        downloadAccounts(page) {
            // assets_and_liabilities
            new Get()
                .list({
                    page: page,
                    type: 'assets_and_liabilities'
                })
                .then((response) => {
                    for (let i = 0; i < response.data.data.length; i++) {
                        if (Object.hasOwn(response.data.data, i)) {
                            let current = response.data.data[i];
                            let groupId = null === current.attributes.object_group_id ? 0 : parseInt(current.attributes.object_group_id);
                            let groupTitle = current.attributes.object_group_title ?? i18next.t("firefly.default_group_title_name");
                            let groupOrder = current.attributes.object_group_order;

                            this.accounts[groupId] ??= {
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
                            this.accounts[groupId].items.push(account);
                        }
                    }
                    let totalPages = parseInt(response.data.meta.pagination.total_pages);
                    if (totalPages > page) {
                        this.downloadAccounts(page + 1);
                        return;
                    }
                    // sort groups.
                    this.accounts = Object.values(this.accounts).sort((a, b) => a.order - b.order);
                    this.loadingAccounts = false;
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
