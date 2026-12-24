/*
 * dates.js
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

import { endOfDay, startOfMonth, startOfYear, subDays } from "date-fns";
import formatDate from "../../util/format-date.js";
import i18next from "i18next";
import { addPeriod, subtractPeriod } from "../../support/get-viewrange.js";

export default () => ({
    range: {
        start: null,
        end: null,
    },
    eventListeners: {
        // ['@CustomEvents.change'](event) {
        //     console.log('I heard that! (dashboard/dates)');
        // }
    },
    updateDatesNoSubmit(e) {
        let split = e.currentTarget._props.value.split("/");
        // console.log("Start is now " + split[0]);
        // console.log("End is now   " + split[1]);
        document.getElementById("customStart").value = split[0];
        document.getElementById("customEnd").value = split[1];
        window.store.set("start", split[0]);
        window.store.set("end", split[1]);
    },
    defaultRange: {
        start: null,
        end: null,
    },
    submitForm() {
        // console.log('submitForm', format(window.store.get('start'), 'yyyy-MM-dd'), format(window.store.get('end'), 'yyyy-MM-dd'));
        // save form and submit for v1.
        document.getElementById("customStart").value = formatDate(window.store.get("start"), "yyyy-MM-dd");
        document.getElementById("customEnd").value = formatDate(window.store.get("end"), "yyyy-MM-dd");
        document.getElementById("daterange-form").submit();
    },
    language: "en_US",
    viewRange: "1M",
    i18next: null,
    // Mon Aug 31 2026 19:00:00 GMT-0500
    // 2026-08-31T19:00:00-05:00
    preferredFormat: "eee LLL dd yyyy HH:mm:ss 'GMT'xxx",

    init() {
        this.i18next = i18next;
        this.viewRange = window.store.get("viewrange");
        if (false === window.enableDates) {
            // console.log("Date selection is disabled on this page.");
            document.getElementById("date-dropdown").style.display = "none";
            return;
        }
        document.getElementById("customDateRangeCalendar").addEventListener("change", (e) => {
            // console.log("Responding to change event in customDateRangeCalendar");
            this.updateDatesNoSubmit(e);
        });
        // console.log('From store: start=', window.store.get("start"));
        // console.log('From store: end=', window.store.get("end"));
        let end = new Date(window.store.get("end"));
        let start = new Date(window.store.get("start"));
        this.range = {
            start: start,
            end: end,
        };
        this.defaultRange = {
            start: start,
            end: end,
        };
        this.language = window.store.get("language");
        this.locale = window.store.get("locale");
        this.locale = "equal" === this.locale ? this.language : this.locale;
        window.__localeId__ = this.locale;
        this.buildDateRange();

        window.store.observe("start", (newValue) => {
            this.range.start = new Date(newValue);
        });
        window.store.observe("end", (newValue) => {
            this.range.end = new Date(newValue);
            this.buildDateRange();
        });
    },

    getTitle(start, end) {
        if (null === start || undefined === start) {
            console.warn("Start date is null or undefined, using value from store.");
            start = new Date(window.store.get("start"));
        }
        if (null === end || undefined === end) {
            console.warn("End date is null or undefined, using value from store.");
            end = new Date(window.store.get("end"));
        }
        const locale = window.store.get("locale");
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
            //console.log('Returned year title', formatDate(start, 'd MMMM y'), formatDate(end, 'd MMMM y'));
            return formatDate(start, i18next.t("config.year_fns", { lng: locale }));
        }
        if (isFirstHalf || isSecondHalf) {
            // console.log('Returned half year title', formatDate(start, 'd MMMM y'), formatDate(end, 'd MMMM y'));
            return formatDate(start, i18next.t("config.month_fns", { lng: locale })) + " - " + formatDate(end, i18next.t("config.month_fns", { lng: locale }));
        }
        if (isQ1 || isQ2 || isQ3 || isQ4) {
            return formatDate(start, i18next.t("config.quarter_fns", { lng: locale }));
        }
        if (isFullMonth) {
            // console.log('Returned month title', formatDate(start, 'd MMMM y'), formatDate(end, 'd MMMM y'));
            return formatDate(start, i18next.t("config.month_fns", { lng: locale }));
        }
        // console.log('Returned title', title);
        return title;
    },
    buildDateRange() {
        // console.log('Dates buildDateRange');

        // generate ranges
        let nextRange = this.getNextRange();
        let prevRange = this.getPrevRange();
        let todayRange = this.getTodayRange();
        let last7 = this.lastDays(7);
        let last30 = this.lastDays(30);
        let mtd = this.mtd();
        let ytd = this.ytd();

        // set the title:
        let element = document.getElementsByClassName("daterange-holder")[0];
        element.textContent = this.getTitle(this.range.start, this.range.end);
        element.setAttribute("data-start", formatDate(this.range.start, this.preferredFormat, "en-US"));
        element.setAttribute("data-end", formatDate(this.range.end, this.preferredFormat, "en-US"));

        // set the current one
        element = document.getElementsByClassName("daterange-current")[0];
        element.textContent = this.getTitle(this.defaultRange.start, this.defaultRange.end);
        element.setAttribute("data-start", formatDate(this.defaultRange.start, this.preferredFormat, "en-US"));
        element.setAttribute("data-end", formatDate(this.defaultRange.end, this.preferredFormat, "en-US"));

        // generate next range
        element = document.getElementsByClassName("daterange-next")[0];
        element.textContent = this.getTitle(nextRange.start, nextRange.end);
        element.setAttribute("data-start", formatDate(nextRange.start, this.preferredFormat, "en-US"));
        element.setAttribute("data-end", formatDate(nextRange.end, this.preferredFormat, "en-US"));

        // previous range.
        element = document.getElementsByClassName("daterange-prev")[0];
        element.textContent = this.getTitle(prevRange.start, prevRange.end);
        element.setAttribute("data-start", formatDate(prevRange.start, this.preferredFormat, "en-US"));
        element.setAttribute("data-end", formatDate(prevRange.end, this.preferredFormat, "en-US"));

        // generate the default range ("Today")
        element = document.getElementsByClassName("daterange-today")[0];
        let todayString = i18next.t("firefly.today");
        todayString = String(todayString).charAt(0).toUpperCase() + String(todayString).slice(1);
        element.textContent = todayString;
        element.setAttribute("data-start", formatDate(todayRange.start, this.preferredFormat, "en-US"));
        element.setAttribute("data-end", formatDate(todayRange.end, this.preferredFormat, "en-US"));

        // last 7
        element = document.getElementsByClassName("daterange-7d")[0];
        element.setAttribute("data-start", formatDate(last7.start, this.preferredFormat, "en-US"));
        element.setAttribute("data-end", formatDate(last7.end, this.preferredFormat, "en-US"));

        // last 30
        element = document.getElementsByClassName("daterange-30d")[0];
        element.setAttribute("data-start", formatDate(last30.start, this.preferredFormat, "en-US"));
        element.setAttribute("data-end", formatDate(last30.end, this.preferredFormat, "en-US"));

        // MTD
        element = document.getElementsByClassName("daterange-mtd")[0];
        element.setAttribute("data-start", formatDate(mtd.start, this.preferredFormat, "en-US"));
        element.setAttribute("data-end", formatDate(mtd.end, this.preferredFormat, "en-US"));

        // YTD
        element = document.getElementsByClassName("daterange-ytd")[0];
        element.setAttribute("data-start", formatDate(ytd.start, this.preferredFormat, "en-US"));
        element.setAttribute("data-end", formatDate(ytd.end, this.preferredFormat, "en-US"));
    },

    getNextRange() {
        //console.log('getNextRange("'+formatDate(this.range.start, 'dd-MM-yyyy')+'", "'+this.viewRange+'")')
        return addPeriod(this.range.start, this.viewRange);
    },

    getPrevRange() {
        //console.log('getPrevRange("'+formatDate(this.range.start, 'dd-MM-yyyy')+'", "'+this.viewRange+'")')
        return subtractPeriod(this.range.start, this.viewRange);
    },

    getTodayRange() {
        let start = window.store.get("defaultstart");
        let end = window.store.get("defaultend");
        return {
            start: start,
            end: end,
        };
    },

    ytd() {
        let end = endOfDay(new Date());
        let start = startOfYear(end);
        return {
            start: start,
            end: end,
        };
    },

    mtd() {
        let end = endOfDay(new Date());
        let start = startOfMonth(end);
        return {
            start: start,
            end: end,
        };
    },

    lastDays(days) {
        let end = endOfDay(new Date());
        let start = subDays(end, days);
        return {
            start: start,
            end: end,
        };
    },

    changeDateRange(e) {
        e.preventDefault();
        let target = e.currentTarget;
        // console.log("changeDateRange: start is", target.getAttribute("data-start"));
        // console.log("changeDateRange: end is", target.getAttribute("data-end"));
        let start = new Date(Date.parse(target.getAttribute("data-start")));
        let end = new Date(Date.parse(target.getAttribute("data-end")));
        // console.log('Start date is', start);
        // console.log('End date is', end);
        window.store.set("start", start);
        window.store.set("end", end);
        this.submitForm();
        return false;
    },
});
