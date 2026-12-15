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
    // lineChart(accountFrontpageUrl, 'accounts-chart');

    if (billCount > 0) {
        multiCurrencyPieChart('chart/bill/frontpage', 'bills-chart');
    }
    if (document.getElementById('categories-chart')) {
        columnChart('chart/category/frontpage', 'categories-chart');
    }
    if (document.getElementById('tags-chart')) {
        columnChart('chart/tag/frontpage', 'tags-chart', true, configureTagsChart, [{
            afterDatasetsUpdate: function (chart) {
                var minimumBarHeight = 4;
                chart.data.datasets.forEach(function (dataset, datasetIndex) {
                    chart.getDatasetMeta(datasetIndex).data.forEach(function (bar, index) {
                        var value = dataset.data[index];
                        var model = bar._model;
                        if (value !== null && Math.abs(model.base - model.y) < minimumBarHeight) {
                            model.y = model.base + (value < 0 ? minimumBarHeight : -minimumBarHeight);
                        }
                    });
                });
            }
        }]);
    }

    function configureTagsChart(options, data) {
        "use strict";
        var maxValue = 0;
        data.datasets.forEach(function (dataset) {
            dataset.data.forEach(function (value) {
                if (value !== null) {
                    maxValue = Math.max(maxValue, value);
                }
            });
        });
        var minimumStep = data.minimum_step;
        var ticks = options.scales.yAxes[0].ticks;
        ticks.min = 0;
        ticks.max = maxValue > 0 ? maxValue : minimumStep;
        ticks.stepSize = Math.max(minimumStep, Math.ceil(maxValue / (6 * minimumStep)) * minimumStep);
    }
    if (document.getElementById('expense-accounts-chart')) {
        columnChart(accountExpenseUrl, 'expense-accounts-chart');
    }
    if (document.getElementById('revenue-accounts-chart')) {
        columnChart(accountRevenueUrl, 'revenue-accounts-chart');
    }
}
