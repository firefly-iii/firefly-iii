/*
 * get-daterange-title.js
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

import formatDate from "./format-date.js";
import i18next from "i18next";

export default function getDateRangeTitle(start, end, locale) {
        if (null === start || undefined === start) {
            console.warn("Start date is null or undefined, using value from store.");
            start = new Date(window.store.get("start"));
        }
        if (null === end || undefined === end) {
            console.warn("End date is null or undefined, using value from store.");
            end = new Date(window.store.get("end"));
        }
        const formatString = i18next.t("config.month_and_day_fns", { lng: locale });
        // is start to end a full month? If so, use the month format.
        const isFullMonth = 1 === start.getDate() && end.getDate() === new Date(end.getFullYear(), end.getMonth() + 1, 0).getDate();
        const isFullYear = 1 === start.getDate() && 31 === end.getDate() && 0 === start.getMonth() && 11 === end.getMonth();
        const isFirstHalf = 1 === start.getDate() && 30 === end.getDate() && 0 === start.getMonth() && 5 === end.getMonth();
        const isSecondHalf = 1 === start.getDate() && 31 === end.getDate() && 6 === start.getMonth() && 11 === end.getMonth();

        const isQ1 = 1 === start.getDate() && 31 === end.getDate() && 0 === start.getMonth() && 2 === end.getMonth();
        const isQ2 = 1 === start.getDate() && 30 === end.getDate() && 3 === start.getMonth() && 5 === end.getMonth();
        const isQ3 = 1 === start.getDate() && 30 === end.getDate() && 6 === start.getMonth() && 8 === end.getMonth();
        const isQ4 = 1 === start.getDate() && 31 === end.getDate() && 9 === start.getMonth() && 11 === end.getMonth();



        let title = formatDate(start, formatString) + " - " + formatDate(end, formatString);

        if (isFullYear) {
            console.log('Returned year title', formatDate(start, 'd MMMM y'), formatDate(end, 'd MMMM y'));
            return formatDate(start, i18next.t("config.year_fns", { lng: locale }));
        }
        if (isFirstHalf || isSecondHalf) {
            console.log('Returned half year title', formatDate(start, 'd MMMM y'), formatDate(end, 'd MMMM y'));
            return formatDate(start, i18next.t("config.month_fns", { lng: locale })) + " - " + formatDate(end, i18next.t("config.month_fns", { lng: locale }));
        }
        if (isQ1 || isQ2 || isQ3 || isQ4) {
            console.log('Returned quarter title', formatDate(start, 'd MMMM y'), formatDate(end, 'd MMMM y'));
            return formatDate(start, i18next.t("config.quarter_fns", { lng: locale }));
        }
        if (isFullMonth) {
            console.log('Returned month title', formatDate(start, 'd MMMM y'), formatDate(end, 'd MMMM y'));
            return formatDate(start, i18next.t("config.month_fns", { lng: locale }));
        }
        console.log('Returned title', title);
        return title;
}
