/*
 * index.js
 * Copyright (c) 2019 james@firefly-iii.org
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


$(function () {
    "use strict";
    // do chart JS stuff.
    drawChart();

});


function drawChart() {
    "use strict";
    lineChart(accountFrontpageUrl, 'accounts-chart');

    if (billCount > 0) {
        multiCurrencyPieChart('chart/bill/frontpage', 'bills-chart');
    }
    stackedColumnChart('chart/budget/frontpage', 'budgets-chart');
    columnChart('chart/category/frontpage', 'categories-chart');
    columnChart(accountExpenseUrl, 'expense-accounts-chart');
    columnChart(accountRevenueUrl, 'revenue-accounts-chart');
    getPiggyBanks();
    console.log('Get all boxes');
    getAllBoxes();

    function getAllBoxes() {
        function renderSummary(selector, values) {
            var target = $(selector);
            if (values.length) target.html(values.join(', '));
            else target.text(summaryUnavailableText);
        }
        // get summary.
        $.getJSON('api/v1/summary/basic?start=' + sessionStart + '&end=' + sessionEnd).done(function (data) {
            var key;

            // balance.
            var balance_top = [];
            var balance_bottom = [];
            var income = [];
            var expenses = [];

            // bills
            var unpaid = [];
            var paid = [];

            // left to spend.
            var left_to_spend_top   = [];
            var left_to_spend_bottom = [];

            // net worth
            var net_worth = [];
            var keepGreen = false;
            var makeBlue = false;

            for (key in data) {
                // balance
                if (key.substring(0, 11) === 'balance-in-') {
                    balance_top.push(data[key].value_parsed);
                    balance_bottom.push(data[key].sub_title);
                }
                if (key.substring(0, 10) === 'earned-in-') income.push(data[key].value_parsed);
                if (key.substring(0, 9) === 'spent-in-') expenses.push(data[key].value_parsed);

                // bills
                if (key.substring(0, 16) === 'bills-unpaid-in-') {
                    unpaid.push(data[key].value_parsed);
                }
                if (key.substring(0, 14) === 'bills-paid-in-') {
                    paid.push(data[key].value_parsed);
                }

                // left to spend
                if (key.substring(0, 17) === 'left-to-spend-in-') {
                    left_to_spend_top.push(data[key].value_parsed);
                    left_to_spend_bottom.push(data[key].sub_title);
                    if(true === data[key].no_available_budgets) {
                        makeBlue = true;
                        $('#box-left-to-spend-text').text(data[key].title);
                    }
                    if(false === data[key].no_available_budgets && parseFloat(data[key].monetary_value) > 0) {
                        keepGreen = true;
                    }
                }

                // net worth
                if (key.substring(0, 13) === 'net-worth-in-') {
                    net_worth.push(data[key].value_parsed);
                }
            }
            if(!keepGreen) {
                $('#box-left-to-spend-box').removeClass('bg-green-gradient').addClass('bg-red-gradient')
            }
            if(makeBlue || left_to_spend_top.length === 0) {
                $('#box-left-to-spend-box').removeClass('bg-red-gradient').removeClass('bg-green-gradient').addClass('bg-blue-gradient')
            }

            // balance
            renderSummary('#box-balance-sums', balance_top);
            renderSummary('#box-income', income);
            renderSummary('#box-expenses', expenses);
            $('#box-balance-list').html(balance_bottom.join(', '));

            // bills
            renderSummary('#box-bills-unpaid', unpaid);
            $('#box-bills-paid').html(paid.join(', '));

            // left to spend
            renderSummary('#box-left-to-spend', left_to_spend_top);
            renderSummary('#box-left-per-day', left_to_spend_bottom);

            // net worth
            renderSummary('#box-net-worth', net_worth);

        }).fail(function () {
            $('#box-balance-sums, #box-income, #box-expenses, #box-bills-unpaid, #box-left-to-spend, #box-left-per-day, #box-net-worth').text(summaryUnavailableText);
            $('#box-balance-list, #box-bills-paid').empty();
            $('#box-left-to-spend-box').removeClass('bg-red-gradient bg-green-gradient').addClass('bg-blue-gradient');
        });
    }

    //getBoxAmounts();
}

/**
 *
 */
function getPiggyBanks() {
    $.getJSON(piggyInfoUrl).done(function (data) {
        if (data.html.length > 0) {
            $('#piggy_bank_overview').html(data.html);
        }
    });
}
