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
import { addAutocomplete } from "./shared/add-autocomplete.js";
import Alpine from "@alpinejs/csp";

window.enableDates = false;

let edit =
    function () {
        return {
            init() {
                // console.log('Generic JS for page with few features.');

                // AC for description
                addAutocomplete(
                    {
                        selector:
                            "input.ac-description",
                        serverUrl:
                            "/api/v1/autocomplete/transactions",
                        valueField:
                            "description",
                        labelField:
                            "description",
                    },
                );

                // AC for destination account
                addAutocomplete(
                    {
                        selector:
                            "input.ac-destination",
                        serverUrl:
                            "/api/v1/autocomplete/accounts",
                        valueField:
                            "name",
                        labelField:
                            "name",
                    },
                );

                // AC for source account
                addAutocomplete(
                    {
                        selector:
                            "input.ac-source",
                        serverUrl:
                            "/api/v1/autocomplete/accounts",
                        valueField:
                            "name",
                        labelField:
                            "name",
                    },
                );

                // AC for category
                addAutocomplete(
                    {
                        selector:
                            "input.ac-category",
                        serverUrl:
                            "/api/v1/autocomplete/categories",
                        valueField:
                            "name",
                        labelField:
                            "name",
                    },
                );
            },
        };
    };

const comps =
    {
        edit,
        sidebar,
        dates,
    };

function loadPage(
    comps,
) {
    // console.log('loadPage');
    Object.keys(
        comps,
    ).forEach(
        (
            comp,
        ) => {
            let data =
                comps[
                    comp
                ]();
            Alpine.data(
                comp,
                () =>
                    data,
            );
            // console.log(comp);
        },
    );
    Alpine.start();
}

// wait for load until bootstrapped event is received.
document.addEventListener(
    "firefly-iii-bootstrapped",
    () => {
        // console.log('Loaded through event listener.');
        loadPage(
            comps,
        );
    },
);
// or is bootstrapped before event is triggered.
if (
    window.bootstrapped
) {
    // console.log('Loaded through window variable.');
    loadPage(
        comps,
    );
}
