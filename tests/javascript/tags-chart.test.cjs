const assert = require('node:assert/strict');
const fs = require('node:fs');
const path = require('node:path');
const test = require('node:test');
const vm = require('node:vm');

function tagsChartOptions() {
    let configure;
    let plugins;
    const context = {
        $() {},
        billCount: 0,
        accountExpenseUrl: '',
        accountRevenueUrl: '',
        document: {getElementById: id => id === 'tags-chart' ? {} : null},
        columnChart(url, id, legend, callback, chartPlugins) {
            if (id === 'tags-chart') {
                configure = callback;
                plugins = chartPlugins;
            }
        },
    };
    const script = fs.readFileSync(path.join(__dirname, '../../public/v1/js/ff/index.js'), 'utf8');
    vm.runInNewContext(script, context);
    context.drawChart();
    return {configure, plugins};
}

test('tags chart fits the largest grouped value and adapts the step', () => {
    const {configure} = tagsChartOptions();
    for (const [value, minimum, step] of [
        [0.1, 0.5, 0.5],
        [0.5, 0.5, 0.5],
        [0.99, 0.5, 0.5],
        [1, 1, 1],
        [1.5, 0.5, 0.5],
        [9.9, 1, 2],
        [1000000, 1, 166667],
    ]) {
        const options = {scales: {yAxes: [{ticks: {}}]}};
        configure(options, {minimum_step: minimum, datasets: [{data: [null, value]}]});
        assert.equal(options.scales.yAxes[0].ticks.min, 0);
        assert.equal(options.scales.yAxes[0].ticks.max, value);
        assert.equal(options.scales.yAxes[0].ticks.stepSize, step);
    }
});

test('zero-valued tags retain a usable scale', () => {
    const options = {scales: {yAxes: [{ticks: {}}]}};
    tagsChartOptions().configure(options, {minimum_step: 0.5, datasets: [{data: [0]}]});
    assert.equal(options.scales.yAxes[0].ticks.max, 0.5);
    assert.equal(options.scales.yAxes[0].ticks.stepSize, 0.5);
});

test('small tag bars stay visible without changing values or drawing missing currencies', () => {
    const {plugins} = tagsChartOptions();
    const datasets = [{data: [1, null]}, {data: [1000000, 0]}];
    const models = [
        [{base: 300, y: 299.9997}, {base: 300, y: 300}],
        [{base: 300, y: 20}, {base: 300, y: 300}],
    ];
    const chart = {
        data: {datasets},
        getDatasetMeta(index) {
            return {data: models[index].map(model => ({_model: model}))};
        },
    };

    plugins[0].afterDatasetsUpdate(chart);
    assert.equal(models[0][0].y, 296);
    assert.equal(models[0][1].y, 300);
    assert.equal(models[1][0].y, 20);
    assert.equal(models[1][1].y, 296);
    assert.deepEqual(datasets, [{data: [1, null]}, {data: [1000000, 0]}]);
});

test('only present account charts are loaded', () => {
    const script = fs.readFileSync(path.join(__dirname, '../../public/v1/js/ff/index.js'), 'utf8');
    for (const available of [[], ['expense-accounts-chart'], ['revenue-accounts-chart'], ['expense-accounts-chart', 'revenue-accounts-chart']]) {
        const loaded = [];
        const context = {
            $() {},
            billCount: 0,
            accountExpenseUrl: 'expense',
            accountRevenueUrl: 'revenue',
            document: {getElementById: id => available.includes(id) ? {} : null},
            columnChart(url, id) { loaded.push(id); },
        };
        vm.runInNewContext(script, context);
        context.drawChart();
        assert.deepEqual(loaded, available);
    }
});
